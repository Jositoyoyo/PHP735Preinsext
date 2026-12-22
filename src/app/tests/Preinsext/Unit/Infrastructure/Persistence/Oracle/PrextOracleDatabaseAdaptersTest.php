<?php

namespace Tests\Preinsext\Unit\Infrastructure\Persistence\Oracle;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextAlojamientos;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextInformacionAdicional;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;

class PrextOracleDatabaseAdaptersTest extends TestCase
{
    public function testCourseTypeQueriesUseYearAndDoNotReadRemovedCode(): void
    {
        $query = $this->query();
        $query->expects(self::exactly(3))->method('prepare')->with(self::callback(static function (string $sql): bool {
            return preg_match('/(?<![a-z_])codalf\b/i', $sql) === 0 && strpos($sql, 'any_anyaca') !== false;
        }))->willReturnSelf();
        $query->expects(self::exactly(2))->method('bindParam')->withConsecutive([':any_anyaca', '2026-27'], ['codnum', '1'])->willReturnSelf();
        $adapter = new PrextTipocurso($this->languageProvider('es'));
        $this->attach($adapter, $query);
        $adapter->findAll();
        $adapter->findActive('2026-27');
        $adapter->findOneByCodNum('1');
    }

    public function testAccommodationAdapterUsesCurrentLanguageAndBindsLookupParameter(): void
    {
        $rows = [(object) ['tipo' => 'F', 'descripcion' => 'Familia']];
        $single = (object) ['tipo' => 'F'];
        $query = $this->query($rows, $single);
        $query->expects(self::exactly(2))->method('prepare')->withConsecutive(
            [self::callback(static function (string $sql): bool { return strpos($sql, 'desces AS descripcion') !== false; })],
            [self::callback(static function (string $sql): bool { return strpos($sql, 'tipo = :tipo') !== false && strpos($sql, 'desces AS descripcion') !== false; })]
        )->willReturnSelf();
        $query->expects(self::once())->method('bindParam')->with('tipo', 'F')->willReturnSelf();
        $query->expects(self::exactly(2))->method('execute')->willReturnSelf();
        $query->expects(self::once())->method('fetchObjectAll')->willReturn($rows);
        $query->expects(self::once())->method('fetchObject')->willReturn($single);
        $adapter = new PrextAlojamientos($this->languageProvider('es'));
        $this->attach($adapter, $query);

        self::assertSame($rows, $adapter->findAll());
        self::assertSame($single, $adapter->findOneByTipo('F'));
    }

    /** @dataProvider courseTypeLookups */
    public function testFindsActiveCourseTypeByYearAndType(string $language, ?object $row): void
    {
        $query = $this->query([], $row);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql) use ($language): bool {
            return strpos($sql, 'nom' . $language . ' nombre') !== false
                && strpos($sql, 'desc' . $language . ' descripcion') !== false
                && strpos($sql, 'any_anyaca = :any_anyaca') !== false
                && strpos($sql, 'tipo_codalf = :tipo_codalf') !== false
                && strpos($sql, "activo = 'S'") !== false;
        }))->willReturnSelf();
        $query->expects(self::exactly(2))->method('bindParam')->withConsecutive(
            [':any_anyaca', '2026-27'], [':tipo_codalf', '48']
        )->willReturnSelf();
        $adapter = new PrextTipocurso($this->languageProvider($language));
        $this->attach($adapter, $query);
        self::assertSame($row, $adapter->findActiveByAnyoAndTipo('2026-27', '48'));
    }

    public function courseTypeLookups(): array
    {
        return [['es', (object) ['codnum' => '1']], ['en', null]];
    }

    public function testAdditionalInformationAdapterBindsCodeAndReturnsRows(): void
    {
        $rows = [(object) ['codalf' => 'PAI', 'activo' => 'S']];
        $query = $this->query($rows);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql): bool {
            return strpos($sql, 'uimpadm.vprext_informacion_adicional') !== false
                && strpos($sql, "activo = 'S'") !== false
                && strpos($sql, "mostrar = 'S'") !== false;
        }))->willReturnSelf();
        $query->expects(self::once())->method('bindParam')->with('codalf', 'PAI')->willReturnSelf();
        $query->expects(self::once())->method('execute')->willReturnSelf();
        $query->expects(self::once())->method('fetchObjectAll')->willReturn($rows);
        $adapter = new PrextInformacionAdicional();
        $this->attach($adapter, $query);

        self::assertSame($rows, $adapter->findByCodalf('PAI'));
    }

    public function testPeriodAdapterSelectsOpenPeriodWithoutRequiringOracle(): void
    {
        $row = (object) ['codnum' => '42'];
        $query = $this->query([], $row);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql): bool {
            return strpos($sql, 'vprext_periodos') !== false && strpos($sql, "flgabierto = 'S'") !== false && strpos($sql, 'order by codnum desc') !== false;
        }))->willReturnSelf();
        $query->expects(self::once())->method('execute')->willReturnSelf();
        $query->expects(self::once())->method('fetchObject')->willReturn($row);
        $adapter = new PrextPeriodos();
        $this->attach($adapter, $query);

        self::assertSame($row, $adapter->findOpen());
    }

    private function query(array $rows = [], ?object $single = null): OracleQueryInterface
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->method('prepare')->willReturnSelf();
        $query->method('bindParam')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn($rows);
        $query->method('fetchObject')->willReturn($single);
        return $query;
    }

    private function attach($adapter, OracleQueryInterface $query): void
    {
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $adapter->setConnection($connection);
    }

    private function languageProvider(string $language): CurrentLangProviderInterface
    {
        $provider = $this->createMock(CurrentLangProviderInterface::class);
        $provider->method('currentLang')->willReturn($language);
        return $provider;
    }
}
