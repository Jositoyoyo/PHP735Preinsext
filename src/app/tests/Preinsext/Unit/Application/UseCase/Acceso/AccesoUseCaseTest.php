<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Acceso;

use PHPUnit\Framework\TestCase;
use Doctrine\Common\Annotations\AnnotationReader;
use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;
use Preinsext\Application\UseCase\Acceso\AccesoCommand;
use Preinsext\Application\UseCase\Acceso\AccesoUseCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Application/Acceso/AccesoUseCaseTest.php --do-not-cache-result
class AccesoUseCaseTest extends TestCase
{
    public function testHandleUsesRealValidationAndRejectsInvalidDocument(): void
    {
        $request = $this->request('NIF', '12345678A');
        $repository = new AccesoSolicitudRepositoryFake();

        /** @var object $periodos */
        $periodos = $this->createMock(PeriodoAcademicoRepositoryInterface::class);
        $periodos->expects(self::never())->method('findOpen');
        $result = (new AccesoUseCase($this->validator(), $repository, $periodos))->handle($request);

        self::assertFalse($result->isSuccess());
        self::assertSame('acceso.num_documento.invalid', $result->getMessage());
    }

    public function testHandleNormalizesAndBuildsPersonaFromExistingSolicitud(): void
    {
        $repository = new AccesoSolicitudRepositoryFake();
        $repository->existingSolicitud = Solicitud::create(
            '10',
            null,
            null,
            'REF001',
            'NIF',
            '12345678Z',
            'Ana',
            'Lopez',
            'D',
            '01/01/00',
            'ES',
            null,
            'ES',
            'Calle Mayor',
            null,
            null,
            '+34',
            '910000000',
            '+34',
            '600000000',
            'ana@example.test',
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            '2026',
            null,
            null,
            null,
            'B',
            null,
            null,
            null
        );

        /** @var object $periodos */
        $periodos = $this->createMock(PeriodoAcademicoRepositoryInterface::class);
        $periodos->expects(self::once())->method('findOpen')->willReturn(null);
        $result = (new AccesoUseCase($this->validator(), $repository, $periodos))
            ->handle($this->request('NIF', '1234-5678 z'));

        self::assertTrue($result->isSuccess());
        self::assertSame('12345678Z', $repository->lastNumdoc);
        self::assertSame('Ana', $result->getData()['persona']->getNombre());
        self::assertSame('REF001', $result->getData()['persona']->getReferencia());
        self::assertNull($result->getData()['periodo']);
    }

    public function testNewPersonCanAccessWithoutAnOpenPeriod(): void
    {
        $periodos = $this->createMock(PeriodoAcademicoRepositoryInterface::class);
        $periodos->method('findOpen')->willReturn(null);
        $result = (new AccesoUseCase($this->validator(), new AccesoSolicitudRepositoryFake(), $periodos))
            ->handle($this->request('NIF', '12345678Z'));

        self::assertTrue($result->isSuccess());
        self::assertNull($result->getData()['periodo']);
        self::assertSame('12345678Z', $result->getData()['persona']->getNumdoc());
    }

    private function request(string $tipoDocumento, string $numDocumento): AccesoCommand
    {
        return new AccesoCommand([
            'tipoDocumento' => $tipoDocumento,
            'numDocumento' => $numDocumento,
            'aceptoPolitica' => '1',
        ]);
    }

    private function validator(): ValidatorInterface
    {
        return Validation::createValidatorBuilder()
            ->enableAnnotationMapping(true)
            ->setDoctrineAnnotationReader(new AnnotationReader())
            ->getValidator();
    }
}

class AccesoSolicitudRepositoryFake implements SolicitudRepositoryInterface
{
    /** @var Solicitud|null */
    public $existingSolicitud;

    /** @var string|null */
    public $lastNumdoc;

    public function findByTipoDocNumdoc(string $tipodoc, string $numdoc): array
    {
        return [];
    }

    public function findOneUltimaNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud
    {
        $this->lastNumdoc = $numdoc;
        return $this->existingSolicitud;
    }

    public function findOneByCodnum(string $codnum): ?Solicitud
    {
        return null;
    }

    public function findOneBorradorByCodnum(string $codnum): ?Solicitud
    {
        return null;
    }

    public function findOneBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud
    {
        return null;
    }

    public function findNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        return [];
    }

    public function findByTipoDocNumIdEstado(string $tipodoc, string $numdoc, string $id_estado): array
    {
        return [];
    }

    public function findBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        return [];
    }

    public function nuevaSolicitud(Solicitud $solicitud): string
    {
        return '';
    }

    public function actualizarSolicitud(Solicitud $solicitud): void
    {
    }

    public function borrarSolicitud(string $codnum): void
    {
    }

    public function registrarSolicitud(Solicitud $solicitud): void
    {
    }
}
