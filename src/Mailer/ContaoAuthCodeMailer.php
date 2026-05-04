<?php

declare(strict_types=1);

namespace Hi1\TwoFactorEmailBundle\Mailer;

use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\Email;
use Contao\User;
use Scheb\TwoFactorBundle\Mailer\AuthCodeMailerInterface;

class ContaoAuthCodeMailer implements AuthCodeMailerInterface
{
    public function __construct(
        private readonly ContaoFramework $framework,
    ) {
    }

    public function sendAuthCode(object $user): void
    {
        if (!$user instanceof User) {
            return;
        }

        $this->framework->initialize();

        $code = (string) $user->emailTwoFactorCode;
        $locale = $user->language ?: 'en';

        if ('de' === $locale) {
            $subject = 'Ihr Contao 2FA CODE';
            $body = "Ihr Bestätigungscode lautet: $code\n\nDieser Code ist 5 Minuten gültig.";
        } else {
            $subject = 'Your Contao 2FA Code';
            $body = "Your verification code is: $code\n\nThis code is valid for 5 minutes.";
        }

        $email = new Email();
        $email->subject = $subject;
        $email->text = $body;
        $email->sendTo($user->email);
    }
}
