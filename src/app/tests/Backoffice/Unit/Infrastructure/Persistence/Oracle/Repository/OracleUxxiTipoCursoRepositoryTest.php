<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiTipoCurso;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleUxxiTipoCursoRepository;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class OracleUxxiTipoCursoRepositoryTest extends TestCase
{
    public function testReadsAndMapsTypes(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql): bool {
            return strpos($sql, 'vprext_uxxi_tipocurso') !== false && strpos($sql, 'nomid1') !== false && strpos($sql, 'nomid3') !== false;
        }))->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([
            (object) ['CODALF' => '48', 'NOMID1' => ' Español ', 'NOMID3' => ' Spanish '],
            (object) ['codalf' => '51', 'nomid1' => null, 'nomid3' => null],
            (object) ['CODALF' => null],
        ]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextUxxiTipoCurso();
        $database->setConnection($connection);
        $tipos = (new OracleUxxiTipoCursoRepository($database))->findAll();

        self::assertCount(2, $tipos);
        self::assertSame('48', $tipos[0]->getCodigo());
        self::assertSame('Español', $tipos[0]->getNombreEs());
        self::assertSame('Spanish', $tipos[0]->getNombreEn());
        self::assertNull($tipos[1]->getNombreEs());
    }
}
