<?php

namespace App\EventSubscriber;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class InactivityLogoutSubscriber implements EventSubscriberInterface
{
    public const TIMEOUT = 30 * 60;

    public function __construct(private Security $security, private UrlGeneratorInterface $urls)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::REQUEST => ['onRequest', 0]];
    }

    public function onRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if (!$event->isMainRequest() || !$request->hasSession() || $this->security->getUser() === null) {
            return;
        }
        $session = $request->getSession();
        $last = $session->get('last_activity');
        if ($last !== null && time() - $last > self::TIMEOUT) {
            $this->security->logout(false);
            $request->getSession()->getFlashBag()->add('warning', 'Byli jste automaticky odhlášeni z důvodu nečinnosti.');
            $event->setResponse(new RedirectResponse($this->urls->generate('app_login')));
            return;
        }
        $session->set('last_activity', time());
    }
}
