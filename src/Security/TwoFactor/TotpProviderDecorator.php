<?php

declare(strict_types=1);

namespace Hi1\TwoFactorEmailBundle\Security\TwoFactor;

use Contao\User;
use Scheb\TwoFactorBundle\Security\TwoFactor\AuthenticationContextInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\TwoFactorFormRendererInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\TwoFactorProviderInterface;

class TotpProviderDecorator implements TwoFactorProviderInterface
{
    public function __construct(
        private readonly TwoFactorProviderInterface $inner,
    ) {
    }

    public function beginAuthentication(AuthenticationContextInterface $context): bool
    {
        $user = $context->getUser();

        if ($user instanceof User && !$user->secret) {
            return false;
        }

        return $this->inner->beginAuthentication($context);
    }

    public function prepareAuthentication(object $user): void
    {
        $this->inner->prepareAuthentication($user);
    }

    public function validateAuthenticationCode(object $user, string $authenticationCode): bool
    {
        return $this->inner->validateAuthenticationCode($user, $authenticationCode);
    }

    public function getFormRenderer(): TwoFactorFormRendererInterface
    {
        return $this->inner->getFormRenderer();
    }
}
