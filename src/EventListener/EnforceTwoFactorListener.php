<?php

declare(strict_types=1);

namespace Hi1\TwoFactorEmailBundle\EventListener;

use Contao\BackendUser;
use Contao\Config;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Routing\ScopeMatcher;
use Scheb\TwoFactorBundle\Security\Authentication\Token\TwoFactorTokenInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

#[AsEventListener(event: KernelEvents::REQUEST, priority: -1)]
class EnforceTwoFactorListener
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly ScopeMatcher $scopeMatcher,
        private readonly TokenStorageInterface $tokenStorage,
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly AuthorizationCheckerInterface $authorizationChecker,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();

        if (!$event->isMainRequest() || !$this->scopeMatcher->isBackendRequest($request)) {
            return;
        }

        $token = $this->tokenStorage->getToken();

        if (!$token) {
            return;
        }

        // Don't interfere while 2FA challenge is in progress
        if ($token instanceof TwoFactorTokenInterface) {
            return;
        }

        $user = $token->getUser();

        if (!$user instanceof BackendUser) {
            return;
        }

        // Don't enforce when an admin is impersonating another user
        if ($this->authorizationChecker->isGranted('IS_IMPERSONATOR')) {
            return;
        }

        // Don't redirect if already on the security page
        if ('security' === $request->query->get('do')) {
            return;
        }

        // Let password change take priority — don't redirect away from it
        if ($user->pwChange || 'contao_backend_password' === $request->attributes->get('_route')) {
            return;
        }

        $this->framework->initialize();

        if (!Config::get('enforceTwoFactor')) {
            return;
        }

        // User has 2FA configured (either method)
        if ($user->useTwoFactor || $user->useEmailTwoFactor) {
            return;
        }

        $event->setResponse(new RedirectResponse(
            $this->urlGenerator->generate('contao_backend', ['do' => 'security']),
        ));
    }
}
