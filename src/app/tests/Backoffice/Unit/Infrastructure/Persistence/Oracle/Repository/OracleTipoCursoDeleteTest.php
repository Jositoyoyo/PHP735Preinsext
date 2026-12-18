<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleTipoCursoRepository;
use PHPUnit\Framework\TestCase;

class OracleTipoCursoDeleteTest extends TestCase
{
    public function testDeletesByInternalIdentifier(): void
    {
        $database = $this->createMock(PrextTipocurso::class);
        $database->expects(self::once())->method('delete')->with('3');
        $tipo = TipoCurso::create('3', 'CDFD', 'Curso', null, null, null, 'N', '54');
        (new OracleTipoCursoRepository($database))->delete($tipo);
    }
}
