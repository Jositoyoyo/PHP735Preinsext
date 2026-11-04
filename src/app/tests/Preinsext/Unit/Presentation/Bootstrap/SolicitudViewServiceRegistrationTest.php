<?php

namespace Tests\Preinsext\Unit\Presentation\Bootstrap;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Solicitud\ISolicitudViewService;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

class SolicitudViewServiceRegistrationTest extends TestCase
{
    public function testServiceAndInterfaceAliasAreRegistered(): void
    {
        $container = new ContainerBuilder();
        $servicesDirectory = dirname(__DIR__, 5)
            . '/preinsext/Presentation/Bootstrap/Services';
        $loader = new PhpFileLoader($container, new FileLocator($servicesDirectory));

        $loader->load('services.php');

        self::assertTrue($container->hasDefinition(SolicitudViewService::class));
        self::assertTrue($container->hasAlias(ISolicitudViewService::class));
        self::assertSame(
            SolicitudViewService::class,
            (string) $container->getAlias(ISolicitudViewService::class)
        );
        self::assertContains(
            ISolicitudViewService::class,
            class_implements(SolicitudViewService::class)
        );
    }
}
