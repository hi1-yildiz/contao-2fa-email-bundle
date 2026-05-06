<?php

declare(strict_types=1);

namespace Hi1\TwoFactorEmailBundle\Security\TwoFactor;

use Contao\User;
use Doctrine\DBAL\Connection;
use Hi1\TwoFactorEmailBundle\Mailer\ContaoAuthCodeMailer;
use Scheb\TwoFactorBundle\Security\TwoFactor\AuthenticationContextInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\TwoFactorFormRendererInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\TwoFactorProviderInterface;

class EmailTwoFactorProvider implements TwoFactorProviderInterface
{
    private const CODE_LIFETIME = 300;
    private const MAX_ATTEMPTS = 5;

    public function __construct(
        private readonly Connection $connection,
        private readonly ContaoAuthCodeMailer $mailer,
    ) {
    }

    public function beginAuthentication(AuthenticationContextInterface $context): bool
    {
        $user = $context->getUser();

        if (!$user instanceof User) {
            return false;
        }

        return (bool) $user->useEmailTwoFactor;
    }

    public function prepareAuthentication(object $user): void
    {
        if (!$user instanceof User) {
            return;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->connection->update('tl_user', [
            'emailTwoFactorCode' => $code,
            'emailTwoFactorCodeCreatedAt' => time(),
            'emailTwoFactorFailedAttempts' => 0,
        ], ['id' => (int) $user->id]);

        $user->emailTwoFactorCode = $code;

        $this->mailer->sendAuthCode($user);
    }

    public function validateAuthenticationCode(object $user, string $authenticationCode): bool
    {
        if (!$user instanceof User) {
            return false;
        }

        $row = $this->connection->fetchAssociative(
            'SELECT emailTwoFactorCode, emailTwoFactorCodeCreatedAt, emailTwoFactorFailedAttempts FROM tl_user WHERE id = ?',
            [(int) $user->id],
        );

        if (!$row || !$row['emailTwoFactorCode']) {
            return false;
        }

        if ((int) $row['emailTwoFactorFailedAttempts'] >= self::MAX_ATTEMPTS) {
            $this->connection->update('tl_user', [
                'emailTwoFactorCode' => '',
                'emailTwoFactorCodeCreatedAt' => 0,
                'emailTwoFactorFailedAttempts' => 0,
                'disable' => 1,
            ], ['id' => (int) $user->id]);

            return false;
        }

        if (time() - (int) $row['emailTwoFactorCodeCreatedAt'] > self::CODE_LIFETIME) {
            return false;
        }

        $valid = hash_equals($row['emailTwoFactorCode'], trim($authenticationCode));

        if ($valid) {
            $this->connection->update('tl_user', [
                'emailTwoFactorCode' => '',
                'emailTwoFactorCodeCreatedAt' => 0,
                'emailTwoFactorFailedAttempts' => 0,
            ], ['id' => (int) $user->id]);
        } else {
            $this->connection->executeStatement(
                'UPDATE tl_user SET emailTwoFactorFailedAttempts = emailTwoFactorFailedAttempts + 1 WHERE id = ?',
                [(int) $user->id],
            );
        }

        return $valid;
    }

    public function getFormRenderer(): TwoFactorFormRendererInterface
    {
        throw new \RuntimeException('The "contao_email" two-factor provider does not support forms');
    }
}
