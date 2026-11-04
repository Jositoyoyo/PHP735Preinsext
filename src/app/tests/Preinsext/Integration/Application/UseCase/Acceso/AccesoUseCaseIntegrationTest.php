<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Acceso;

use Preinsext\Application\UseCase\Acceso\AccesoCommand;
use Preinsext\Application\UseCase\Acceso\AccesoUseCase;
use Preinsext\Domain\Entity\Persona;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OraclePeriodoAcademicoRepository;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Integration/Application/UseCase/Acceso/AccesoUseCaseIntegrationTest.php --do-not-cache-result
class AccesoUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testValidDocumentReturnsNewPersonaAndLatestAcademicPeriodFromOracle(): void
    {
        $periodosDb = new PrextPeriodos();
        $periodosDb->setConnection($this->connection);
        $periodos = new OraclePeriodoAcademicoRepository($periodosDb);
        $periodoEsperado = $periodos->findLatest();

        if ($periodoEsperado === null) {
            self::markTestSkipped('No academic period is available in Oracle.');
        }

        $numdoc = $this->uniqueValidNif();
        $numdocIntroducido = substr($numdoc, 0, 4) . '-' . substr($numdoc, 4, 4) . ' ' . substr($numdoc, 8);
        $result = (new AccesoUseCase($this->validator(), $this->solicitudes, $periodos))->handle(
            new AccesoCommand([
                'tipoDocumento' => 'NIF',
                'numDocumento' => $numdocIntroducido,
                'aceptoPolitica' => '1',
            ])
        );

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(Persona::class, $result->getData()['persona']);
        self::assertSame('NIF', $result->getData()['persona']->getTipodoc());
        self::assertSame($numdoc, $result->getData()['persona']->getNumdoc());
        self::assertSame($periodoEsperado->getCodnum(), $result->getData()['periodo']->getCodnum());
        self::assertSame($periodoEsperado->getAnyoAcademico(), $result->getData()['periodo']->getAnyoAcademico());
    }

    public function testInvalidDocumentIsRejectedBySymfonyValidator(): void
    {
        $periodosDb = new PrextPeriodos();
        $periodosDb->setConnection($this->connection);
        $periodos = new OraclePeriodoAcademicoRepository($periodosDb);

        $result = (new AccesoUseCase($this->validator(), $this->solicitudes, $periodos))->handle(
            new AccesoCommand([
                'tipoDocumento' => 'NIF',
                'numDocumento' => '12345678A',
                'aceptoPolitica' => '1',
            ])
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('acceso.num_documento.invalid', $result->getMessage());
    }

    private function uniqueValidNif(): string
    {
        $letters = 'TRWAGMYFPDXBNJZSQVHLCKE';

        do {
            $digits = (string) random_int(10000000, 99999999);
            $numdoc = $digits . $letters[(int) $digits % 23];
        } while ($this->solicitudes->findOneUltimaNoBorradorByTipoDocNumDoc('NIF', $numdoc) !== null);

        return $numdoc;
    }
}
