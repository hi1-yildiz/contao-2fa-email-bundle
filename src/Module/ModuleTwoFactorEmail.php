<?php

declare(strict_types=1);

namespace Hi1\TwoFactorEmailBundle\Module;

use Contao\BackendUser;
use Contao\Config;
use Contao\CoreBundle\Exception\RedirectResponseException;
use Contao\Image;
use Contao\Input;
use Contao\ModuleTwoFactor;
use Contao\System;
use Doctrine\DBAL\Connection;
use Hi1\TwoFactorEmailBundle\Mailer\ContaoAuthCodeMailer;

class ModuleTwoFactorEmail extends ModuleTwoFactor
{
    private Connection $connection;
    private ContaoAuthCodeMailer $authCodeMailer;

    protected function compile(): void
    {
        $container = System::getContainer();
        $this->connection = $container->get('database_connection');
        $this->authCodeMailer = $container->get(ContaoAuthCodeMailer::class);

        $user = BackendUser::getInstance();

        // When act=enable, temporarily clear useTwoFactor so parent enters
        // the enableTwoFactor() flow (shows QR code). This covers both:
        // - Email→TOTP switch (useEmailTwoFactor is true)
        // - Editing/reconfiguring existing TOTP setup
        $enteringTotpSetup = ('enable' === Input::get('act') && $user->useTwoFactor);
        $switchingToTotp = $enteringTotpSetup && $user->useEmailTwoFactor;

        if ($enteringTotpSetup) {
            $user->useTwoFactor = false;
        }

        // When switching Email→TOTP, disable email 2FA via direct DB update
        // before parent processes the form (User::save() doesn't persist custom fields).
        if ($switchingToTotp && 'tl_two_factor' === Input::post('FORM_SUBMIT')) {
            $this->clearEmailTwoFactorIfTotpValid($user, $container);
        }

        $this->handleEmailForms($user);

        parent::compile();

        // Restore correct template state after parent
        $user = BackendUser::getInstance();
        $this->Template->isEmailEnabled = (bool) $user->useEmailTwoFactor;
        $this->Template->userEmailMasked = $this->maskEmail((string) $user->email);

        $this->Template->enforceTwoFactor = (bool) Config::get('enforceTwoFactor');

        $this->addPasskeyIcons($container);
    }

    /**
     * Contao renders the passkey list from version 5.5 on. The parent already
     * fills the template data for it; only the backend icons cannot be built
     * from Twig, so they are passed as ready-made markup.
     *
     * On Contao 5.3 and 5.4 there are no passkeys and nothing is set, which is
     * what the template checks for.
     */
    private function addPasskeyIcons(object $container): void
    {
        // array_key_exists statt isset: Twigs "is defined" im Template ist
        // ebenfalls true, wenn der Wert null ist - beide Pruefungen muessen
        // dieselbe Antwort geben.
        if (!\array_key_exists('credentials', $this->Template->getData())) {
            return;
        }

        $translator = $container->get('translator');

        $this->Template->passkeyIconSave = Image::getHtml('save.svg', $translator->trans('MSC.save', [], 'contao_default'));
        $this->Template->passkeyIconEdit = Image::getHtml('edit.svg', $translator->trans('MSC.edit', [], 'contao_default'));
        $this->Template->passkeyIconDelete = Image::getHtml('delete.svg', $translator->trans('MSC.delete', [], 'contao_default'));
    }

    private function clearEmailTwoFactorIfTotpValid(BackendUser $user, object $container): void
    {
        $authenticator = $container->get('contao.security.two_factor.authenticator');
        $code = Input::post('verify') ?? '';

        if (!$authenticator->validateCode($user, $code)) {
            return;
        }

        $this->connection->update('tl_user', [
            'useEmailTwoFactor' => 0,
            'emailTwoFactorCode' => '',
            'emailTwoFactorCodeCreatedAt' => 0,
        ], ['id' => (int) $user->id]);

        $user->useEmailTwoFactor = false;
    }

    private function handleEmailForms(BackendUser $user): void
    {
        $formSubmit = Input::post('FORM_SUBMIT');

        if ('tl_two_factor_disable' === $formSubmit) {
            throw new RedirectResponseException(
                System::getContainer()->get('router')->generate('contao_backend', ['do' => 'security']),
            );
        }

        if ('tl_two_factor_email_manage' === $formSubmit) {
            $action = Input::post('manage_action');

            if ('disable' === $action) {
                $this->disableEmailTwoFactor($user);
            } elseif ('switch' === $action) {
                $this->switchMethod('enable');
            }

            return;
        }

        if ('tl_two_factor_totp_manage' === $formSubmit) {
            $action = Input::post('manage_action');

            if ('disable' === $action) {
                $this->disableTotpTwoFactor($user);
            } elseif ('switch' === $action) {
                $this->switchMethod('enable_email');
            }

            return;
        }

        if ('tl_two_factor_email_verify' === $formSubmit) {
            $this->verifyEmailCode($user);
            $this->Template->enableEmail = true;
            $this->Template->emailCodeSent = true;
            $this->Template->userEmailMasked = $this->maskEmail((string) $user->email);
            return;
        }

        if (\in_array($formSubmit, ['tl_two_factor_email_send', 'tl_two_factor_email_resend'], true)) {
            $this->sendVerificationCode($user);
            $this->Template->enableEmail = true;
            $this->Template->emailCodeSent = true;
            $this->Template->userEmailMasked = $this->maskEmail((string) $user->email);
            return;
        }

        if ('enable_email' === Input::get('act')) {
            $this->Template->enableEmail = true;
            $this->Template->userEmailMasked = $this->maskEmail((string) $user->email);
        }
    }

    private function sendVerificationCode(BackendUser $user): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->connection->update('tl_user', [
            'emailTwoFactorCode' => $code,
            'emailTwoFactorCodeCreatedAt' => time(),
        ], ['id' => (int) $user->id]);

        $user->emailTwoFactorCode = $code;

        $this->authCodeMailer->sendAuthCode($user);
    }

    private function verifyEmailCode(BackendUser $user): void
    {
        $code = trim(Input::post('verify_email') ?? '');

        $row = $this->connection->fetchAssociative(
            'SELECT emailTwoFactorCode, emailTwoFactorCodeCreatedAt FROM tl_user WHERE id = ?',
            [(int) $user->id],
        );

        if (
            $row
            && $row['emailTwoFactorCode']
            && $code
            && time() - (int) $row['emailTwoFactorCodeCreatedAt'] <= 300
            && hash_equals($row['emailTwoFactorCode'], $code)
        ) {
            $user->useEmailTwoFactor = true;
            $user->useTwoFactor = true;
            $user->secret = null;
            $user->emailTwoFactorCode = '';
            $user->emailTwoFactorCodeCreatedAt = 0;
            $user->save();

            throw new RedirectResponseException(
                System::getContainer()->get('router')->generate('contao_backend', ['do' => 'security']),
            );
        }

        $this->Template->emailError = true;
        $this->Template->emailCodeSent = true;
    }

    private function verifyPassword(BackendUser $user): bool
    {
        $request = System::getContainer()->get('request_stack')->getCurrentRequest();
        $password = $request?->request->get('password_confirm', '') ?? '';

        return '' !== $password && password_verify($password, $user->password);
    }

    private function disableEmailTwoFactor(BackendUser $user): void
    {
        if (!$this->verifyPassword($user)) {
            $this->Template->passwordError = true;

            return;
        }

        $user->useEmailTwoFactor = false;
        $user->useTwoFactor = false;
        $user->emailTwoFactorCode = '';
        $user->emailTwoFactorCodeCreatedAt = 0;
        $user->save();

        throw new RedirectResponseException(
            System::getContainer()->get('router')->generate('contao_backend', ['do' => 'security']),
        );
    }

    private function disableTotpTwoFactor(BackendUser $user): void
    {
        if (!$user->useTwoFactor) {
            return;
        }

        if (!$this->verifyPassword($user)) {
            $this->Template->passwordError = true;

            return;
        }

        $user->secret = null;
        $user->useTwoFactor = false;
        $user->backupCodes = null;
        $user->save();

        System::getContainer()->get('contao.security.two_factor.trusted_device_manager')->clearTrustedDevices($user);

        throw new RedirectResponseException(
            System::getContainer()->get('router')->generate('contao_backend', ['do' => 'security']),
        );
    }

    private function switchMethod(string $act): void
    {
        if (!$this->verifyPassword(BackendUser::getInstance())) {
            $this->Template->passwordError = true;

            return;
        }

        throw new RedirectResponseException(
            System::getContainer()->get('router')->generate('contao_backend', ['do' => 'security', 'act' => $act]),
        );
    }

    private function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return $email;
        }

        [$local, $domain] = explode('@', $email, 2);

        if (\strlen($local) <= 2) {
            return $local[0] . '*@' . $domain;
        }

        return $local[0] . str_repeat('*', \strlen($local) - 2) . substr($local, -1) . '@' . $domain;
    }
}
