<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextCursosListTest extends TestCase
{
    public function testImportKeyUsesInternalTypeIdentifier(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql): bool {
            return strpos($sql, 'c.tipocurso_codnum = :tipo_codnum') !== false
                && strpos($sql, 'c.tipo_codalf =') === false;
        }))->willReturnSelf();
        $params = [];
        $query->method('bindParam')->willReturnCallback(static function ($key, $value) use (&$params, $query) { $params[$key] = $value; return $query; });
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObject')->willReturn((object) ['codnum' => '1']);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCursos();
        $database->setConnection($connection);
        self::assertTrue($database->existsByImportKey('6662', '2', '6', '2026', '2026-27', '42'));
        self::assertSame('42', $params[':tipo_codnum']);
    }

    public function testFiltersAreBoundAndDatesUseInclusiveLimits(): void
    {
        $sql = '';
        $params = [];
        $query = $this->createMock(OracleQueryInterface::class);
        $query->method('prepare')->willReturnCallback(static function ($value) use (&$sql, $query) { $sql = $value; return $query; });
        $query->method('bindParam')->willReturnCallback(static function ($key, $value) use (&$params, $query) { $params[$key] = $value; return $query; });
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCursos();
        $database->setConnection($connection);
        $criteria = CursoListCriteria::fromArray(['codigo' => 'A%_', 'nombre' => "X' OR 1=1", 'tipo_curso' => '48', 'semanas' => '0', 'mes' => '6', 'estado' => 'N', 'fecha_inicio' => '2026-06-01', 'fecha_fin' => '2026-06-30'], '2026-27');
        self::assertSame([], $database->findByListCriteria($criteria));
        self::assertSame('2026-27', $params[':any_anyaca']);
        self::assertSame('%A\\%\\_%', $params[':codigo']);
        self::assertSame("%X' OR 1=1%", $params[':nombre']);
        self::assertSame('0', $params[':semanas']);
        self::assertSame('48', $params[':tipo_curso']);
        self::assertStringContainsString('c.tipocurso_codnum = :tipo_curso', $sql);
        self::assertSame('2026-06-30', $params[':fecha_fin']);
        self::assertStringContainsString("c.fecha_inicio >= TO_DATE(:fecha_inicio, 'YYYY-MM-DD')", $sql);
        self::assertStringContainsString("c.fecha_fin < TO_DATE(:fecha_fin, 'YYYY-MM-DD') + 1", $sql);
        self::assertStringNotContainsString("X' OR 1=1", $sql);
        $params = [];
        $database->findByListCriteria(CursoListCriteria::fromArray([], '2026-27'));
        self::assertArrayNotHasKey(':tipo_curso', $params);
        self::assertStringNotContainsString('c.tipocurso_codnum = :tipo_curso', $sql);
    }
}
