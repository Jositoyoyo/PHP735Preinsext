<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\Update;

use Backoffice\Application\UseCase\Solicitud\Update\SolicitudUpdateUpdateCommand;
use Backoffice\Application\UseCase\Solicitud\Update\SolicitudUpdateUseCase;
use Backoffice\Domain\Entity\Solicitud\SolicitudHistorial;
use Backoffice\Domain\Entity\Solicitud\SolicitudPreferencias;
use Backoffice\Domain\Repository\Solicitud\SolicitudHistorialRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudPreferenciasRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Unit/Application/UseCase/Solicitud/Update/SolicitudUpdateUseCaseTest.php --do-not-cache-result
class SolicitudUpdateUseCaseTest extends TestCase
{
    public function testRejectsInvalidRequestBeforeRepositoryLookup(): void
    {
        $preferencias = $this->createMock(SolicitudPreferenciasRepositoryInterface::class);
        $preferencias->expects(self::never())->method('findOneBySolCodnum');
        $historial = $this->createMock(SolicitudHistorialRepositoryInterface::class);
        $historial->expects(self::never())->method('insert');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->expects(self::never())->method('findEstadoPreferenciasByCodalf');

        $result = (new SolicitudUpdateUseCase(
            $preferencias,
            $historial,
            $uimp,
            $this->validatorWithViolation('app.solicitudes.form.messages.invalid_request')
        ))->execute(new SolicitudUpdateUpdateCommand(0, 'admin', 'ADM', null, null));

        self::assertFalse($result->isSuccess());
        self::assertSame('app.solicitudes.form.messages.invalid_request', $result->getMessage());
    }

    public function testReturnsNotFoundWhenPreferencesDoNotExist(): void
    {
        $preferencias = $this->createMock(SolicitudPreferenciasRepositoryInterface::class);
        $preferencias->expects(self::once())->method('findOneBySolCodnum')->with(10)->willReturn(null);
        $preferencias->expects(self::never())->method('update');
        $historial = $this->createMock(SolicitudHistorialRepositoryInterface::class);
        $historial->expects(self::never())->method('insert');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->expects(self::never())->method('findEstadoPreferenciasByCodalf');

        $result = (new SolicitudUpdateUseCase(
            $preferencias,
            $historial,
            $uimp,
            $this->validatorWithoutViolations()
        ))->execute(new SolicitudUpdateUpdateCommand(10, 'admin', 'ADM', null, null));

        self::assertFalse($result->isSuccess());
        self::assertSame('app.solicitudes.form.messages.not_found', $result->getMessage());
    }

    public function testReturnsNotFoundWhenCurrentOrNewStateDoesNotExist(): void
    {
        $preferencia = $this->preferencia();
        $preferencias = $this->createMock(SolicitudPreferenciasRepositoryInterface::class);
        $preferencias->method('findOneBySolCodnum')->willReturn($preferencia);
        $preferencias->expects(self::never())->method('update');
        $historial = $this->createMock(SolicitudHistorialRepositoryInterface::class);
        $historial->expects(self::never())->method('insert');

        $missingCurrent = $this->createMock(UimpRepositoryInterface::class);
        $missingCurrent->expects(self::once())
            ->method('findEstadoPreferenciasByCodalf')
            ->with('PEN')
            ->willReturn(null);
        $currentResult = (new SolicitudUpdateUseCase(
            $preferencias,
            $historial,
            $missingCurrent,
            $this->validatorWithoutViolations()
        ))->execute(new SolicitudUpdateUpdateCommand(10, 'admin', 'ADM', null, null));

        $missingNew = $this->createMock(UimpRepositoryInterface::class);
        $missingNew->expects(self::exactly(2))
            ->method('findEstadoPreferenciasByCodalf')
            ->withConsecutive(['PEN'], ['ADM'])
            ->willReturnOnConsecutiveCalls((object) ['id' => 'PEN', 'descripcion' => 'Pendiente'], null);
        $newResult = (new SolicitudUpdateUseCase(
            $preferencias,
            $historial,
            $missingNew,
            $this->validatorWithoutViolations()
        ))->execute(new SolicitudUpdateUpdateCommand(10, 'admin', 'ADM', null, null));

        self::assertSame('app.solicitudes.form.messages.not_found', $currentResult->getMessage());
        self::assertSame('app.solicitudes.form.messages.not_found', $newResult->getMessage());
    }

    public function testUpdatesPreferencesAndWritesHistory(): void
    {
        $preferencia = $this->preferencia();
        $preferencias = $this->createMock(SolicitudPreferenciasRepositoryInterface::class);
        $preferencias->expects(self::once())->method('findOneBySolCodnum')->with(10)->willReturn($preferencia);
        $preferencias->expects(self::once())
            ->method('update')
            ->with(self::callback(function (SolicitudPreferencias $updated): bool {
                return $updated->getSolCodnum() === '10'
                    && $updated->getIdEstado() === 'ADM'
                    && $updated->getObservaciones() === 'Observacion interna'
                    && $updated->getMotivosDenegacion() === 'Motivo';
            }));

        $historial = $this->createMock(SolicitudHistorialRepositoryInterface::class);
        $historial->expects(self::once())
            ->method('insert')
            ->with(self::callback(function (SolicitudHistorial $log): bool {
                return $log->getSolCodnum() === '10'
                    && $log->getEstadoAnterior() === 'Pendiente'
                    && $log->getEstadoNuevo() === 'Admitida'
                    && $log->getUsuario() === 'admin'
                    && $log->getObservaciones() === 'Observacion interna';
            }))
            ->willReturn(1);

        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->expects(self::exactly(2))
            ->method('findEstadoPreferenciasByCodalf')
            ->withConsecutive(['PEN'], ['ADM'])
            ->willReturnOnConsecutiveCalls(
                (object) ['id' => 'PEN', 'descripcion' => 'Pendiente'],
                (object) ['id' => 'ADM', 'descripcion' => 'Admitida']
            );

        $result = (new SolicitudUpdateUseCase(
            $preferencias,
            $historial,
            $uimp,
            $this->validatorWithoutViolations()
        ))->execute(new SolicitudUpdateUpdateCommand(
            10,
            ' admin ',
            ' ADM ',
            ' Observacion interna ',
            ' Motivo '
        ));

        self::assertTrue($result->isSuccess());
    }

    private function preferencia(): SolicitudPreferencias
    {
        return SolicitudPreferencias::create(10, 'PEN', 'Pendiente', null, null, null, null);
    }

    private function validatorWithViolation(string $message): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList([
                new ConstraintViolation($message, null, [], null, '', null),
            ]));

        return $validator;
    }

    private function validatorWithoutViolations(): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        return $validator;
    }
}
