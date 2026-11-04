<?php

namespace Tests\Preinsext\Unit\Presentation\Bootstrap;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\AlojamientoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\InformacionAdicionalRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\UimpRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleAlojamientoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleInformacionAdicionalRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OraclePeriodoAcademicoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleUimpRepository;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

class RepositoryPortsRegistrationTest extends TestCase
{
    /**
     * @dataProvider repositoryAliasesProvider
     */
    public function testApplicationRepositoryAliasIsRegistered(
        string $interface,
        string $implementation
    ): void {
        $container = new ContainerBuilder();
        $servicesDirectory = dirname(__DIR__, 5)
            . '/preinsext/Presentation/Bootstrap/Services';
        $loader = new PhpFileLoader($container, new FileLocator($servicesDirectory));

        $loader->load('oracle.php');

        self::assertTrue($container->hasAlias($interface));
        self::assertSame($implementation, (string) $container->getAlias($interface));
        self::assertContains($interface, class_implements($implementation));
    }

    public function repositoryAliasesProvider(): array
    {
        return [
            [AlojamientoRepositoryInterface::class, OracleAlojamientoRepository::class],
            [InformacionAdicionalRepositoryInterface::class, OracleInformacionAdicionalRepository::class],
            [PeriodoAcademicoRepositoryInterface::class, OraclePeriodoAcademicoRepository::class],
            [UimpRepositoryInterface::class, OracleUimpRepository::class],
        ];
    }
}
