<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use PHPUnit\Framework\TestCase;
use Preinsext\Application\UseCase\Solicitud\Registrar\SolicitudRegistrarActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Registrar\SolicitudRegistrarCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SolicitudRegistrarActionUseCaseTest extends TestCase
{
    public function testMissingDraftReturnsInvalidWithoutValidatingOrDispatching(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneBorradorByCodnum')->with('S1')->willReturn(null);
        $repository->expects(self::never())->method('registrarSolicitud');
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::never())->method('validate');
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::never())->method('runAsync');

        $result = (new SolicitudRegistrarActionUseCase($validator, $repository, $runner))
            ->handle(new SolicitudRegistrarCommand('S1', 'es', ['acepto_condiciones' => '1']));

        self::assertSame('item_no_encontrado', $result->getMessage());
    }

    public function testValidationFailureKeepsTheDraftOutOfTheRepositoryAndReportsErrors(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'en', 'REF1');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneBorradorByCodnum')->willReturn($solicitud);
        $repository->expects(self::never())->method('registrarSolicitud');
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList([
            new ConstraintViolation('documentos.acepto_condiciones_obligatorio', null, [], null, 'acepto_condiciones', null),
        ]));
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::never())->method('runAsync');

        $result = (new SolicitudRegistrarActionUseCase($validator, $repository, $runner))
            ->handle(new SolicitudRegistrarCommand('S1', 'es'));

        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertSame('documentos.acepto_condiciones_obligatorio', $result->getData('errores')['acepto_condiciones']);
        self::assertSame($solicitud, $result->getData('solicitud'));
        self::assertSame('N', $solicitud->getAceptoCondiciones());
        self::assertSame('N', $solicitud->getConsientoImagen());
        self::assertSame('es', $solicitud->getIdiomaFormulario());
    }

    public function testSuccessfulRegistrationPersistsAndDispatchesNotification(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'en', 'REF1');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneBorradorByCodnum')->with('S1')->willReturn($solicitud);
        $repository->expects(self::once())->method('registrarSolicitud')->with($solicitud);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::once())->method('runAsync')->with(self::callback(function ($request): bool {
            self::assertSame([
                'php', 'console-app.php', 'preinsext:solicitud-registro-email', '--codnum=S1',
            ], $request->toArray());
            return true;
        }));

        $result = (new SolicitudRegistrarActionUseCase($validator, $repository, $runner))
            ->handle(new SolicitudRegistrarCommand('S1', 'es', [
                'acepto_condiciones' => '1', 'consiento_imagen' => '1',
            ]));

        self::assertTrue($result->isSuccess());
        self::assertSame($solicitud, $result->getData());
        self::assertSame('S', $solicitud->getAceptoCondiciones());
        self::assertSame('S', $solicitud->getConsientoImagen());
    }
}
