<?php

namespace Tests\Preinsext\Unit\Presentation\EventSubscriber;

use PHPUnit\Framework\TestCase;
use Preinsext\Presentation\EventSubscriber\LocaleSubscriber;
use Preinsext\Presentation\EventSubscriber\PageTitleSubscriber;
use Preinsext\Presentation\EventSubscriber\RequestContextSubscriber;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Translation\Translator;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class EventSubscribersTest extends TestCase
{
    public function testLocaleSubscriberUsesQueryThenSessionThenDefaultAndSkipsSubrequests(): void
    {
        $session = new Session(new MockArraySessionStorage());
        $translator = new Translator('en');
        $subscriber = new LocaleSubscriber($session, 'es', $translator);
        $kernel = $this->createMock(HttpKernelInterface::class);

        $session->set('_locale', 'fr');
        $request = Request::create('/');
        $subscriber->onRequest(new RequestEvent($kernel, $request, HttpKernelInterface::MAIN_REQUEST));
        self::assertSame('fr', $request->getLocale());
        self::assertSame('fr', $translator->getLocale());

        $queryRequest = Request::create('/?locale=en');
        $subscriber->onRequest(new RequestEvent($kernel, $queryRequest, HttpKernelInterface::MAIN_REQUEST));
        self::assertSame('en', $queryRequest->getLocale());
        self::assertSame('en', $session->get('_locale'));

        $subRequest = Request::create('/');
        $subRequest->setLocale('de');
        $subscriber->onRequest(new RequestEvent($kernel, $subRequest, HttpKernelInterface::SUB_REQUEST));
        self::assertSame('de', $subRequest->getLocale());
        self::assertSame('en', $translator->getLocale());
    }

    public function testLocaleSubscriberUsesConfiguredDefaultWhenNoQueryOrSessionLocaleExists(): void
    {
        $session = new Session(new MockArraySessionStorage());
        $translator = new Translator('en');
        $request = Request::create('/');

        (new LocaleSubscriber($session, 'es', $translator))->onRequest(
            new RequestEvent($this->createMock(HttpKernelInterface::class), $request, HttpKernelInterface::MAIN_REQUEST)
        );

        self::assertSame('es', $request->getLocale());
        self::assertSame('es', $session->get('_locale'));
    }

    public function testPageTitleSubscriberTranslatesRequestAttributeAndAddsTwigGlobal(): void
    {
        $request = Request::create('/');
        $request->setLocale('es');
        $request->attributes->set('locale', 'home.title');
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->expects(self::once())->method('trans')->with('home.title', [], null, 'es')->willReturn('Inicio');
        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())->method('addGlobal')->with('page_title', 'Inicio');

        (new PageTitleSubscriber($translator, $twig))->onKernelController(
            new ControllerEvent($this->createMock(KernelInterface::class), static function (): void {}, $request, HttpKernelInterface::MAIN_REQUEST)
        );
    }

    public function testPageTitleSubscriberUsesDefaultTranslationWhenAttributeIsAbsent(): void
    {
        $request = Request::create('/');
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->expects(self::once())->method('trans')->with('page.default_title', [], null, 'en')->willReturn('App');
        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())->method('addGlobal')->with('page_title', 'App');

        (new PageTitleSubscriber($translator, $twig))->onKernelController(
            new ControllerEvent($this->createMock(KernelInterface::class), static function (): void {}, $request, HttpKernelInterface::MAIN_REQUEST)
        );
    }

    public function testRequestContextSubscriberUpdatesOnlyMainRequestsAndAddsIndexScript(): void
    {
        $context = new RequestContext();
        $subscriber = new RequestContextSubscriber($context);
        $kernel = $this->createMock(HttpKernelInterface::class);
        $request = Request::create('/app/home');
        $subscriber->onRequest(new RequestEvent($kernel, $request, HttpKernelInterface::MAIN_REQUEST));
        self::assertStringEndsWith('/index.php', $context->getBaseUrl());

        $before = $context->getBaseUrl();
        $subRequest = Request::create('/other');
        $subscriber->onRequest(new RequestEvent($kernel, $subRequest, HttpKernelInterface::SUB_REQUEST));
        self::assertSame($before, $context->getBaseUrl());
    }
}
