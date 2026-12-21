<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextCursosListTest extends TestCase
{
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
        $criteria = new CursoListCriteria('2026-27', ['codigo' => 'A%_', 'nombre' => "X' OR 1=1", 'semanas' => '0', 'mes' => '6', 'estado' => 'N', 'fecha_inicio' => '2026-06-01', 'fecha_fin' => '2026-06-30']);
        self::assertSame([], $database->findByListCriteria($criteria));
        self::assertSame('2026-27', $params[':any_anyaca']);
        self::assertSame('%A\\%\\_%', $params[':codigo']);
        self::assertSame("%X' OR 1=1%", $params[':nombre']);
        self::assertSame('0', $params[':semanas']);
        self::assertSame('2026-06-30', $params[':fecha_fin']);
        self::assertStringContainsString("c.fecha_inicio >= TO_DATE(:fecha_inicio, 'YYYY-MM-DD')", $sql);
        self::assertStringContainsString("c.fecha_fin < TO_DATE(:fecha_fin, 'YYYY-MM-DD') + 1", $sql);
        self::assertStringNotContainsString("X' OR 1=1", $sql);
    }
}
