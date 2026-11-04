<?php

namespace Tests\Backoffice\Unit\Presentation\TwigExtensions;

use Backoffice\Presentation\TwigExtensions\BackofficeTwigExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class BackofficeTwigExtensionTest extends TestCase
{
    public function testRegistersVersionFunctionsAndExposesJsonMetadata(): void
    {
        $extension = new BackofficeTwigExtension(
            $this->createMock(SessionInterface::class),
            new RequestStack()
        );
        $functionNames = array_map(static function ($function): string {
            return $function->getName();
        }, $extension->getFunctions());

        self::assertContains('app_version', $functionNames);
        self::assertContains('app_version_details', $functionNames);
        self::assertSame('20260826', $extension->appVersion());
        self::assertTrue($extension->appVersionDetails()['available']);
    }
}
