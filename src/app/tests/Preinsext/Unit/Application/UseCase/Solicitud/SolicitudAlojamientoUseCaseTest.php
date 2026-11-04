<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\UseCase\Solicitud\Alojamiento\SolicitudAlojamientoCommand;
use Preinsext\Application\UseCase\Solicitud\Alojamiento\SolicitudAlojamientoActionUseCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SolicitudAlojamientoActionUseCaseTest extends TestCase
{
    public function testReturnsNotFoundWhenSolicitudDoesNotExist(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())->method('findOneByCodnum')->with('10')->willReturn(null);
        $repository->expects(self::never())->method('actualizarSolicitud');

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::never())->method('validate');

        $result = (new SolicitudAlojamientoActionUseCase($repository, $validator))
            ->handle(new SolicitudAlojamientoCommand(['aloj_no_check' => '1'], '10'));

        self::assertFalse($result->isSuccess());
        self::assertSame('common.solicitud_no_encontrada', $result->getMessage());
    }

    public function testReturnsBadRequestWhenValidationFailsAfterUpdatingSolicitudInMemory(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('10')->willReturn($solicitud);
        $repository->expects(self::never())->method('actualizarSolicitud');

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())
            ->method('validate')
            ->willReturn($this->violations('app.validation.alojamiento_opcion', 'aloj_check'));

        $result = (new SolicitudAlojamientoActionUseCase($repository, $validator))
            ->handle(new SolicitudAlojamientoCommand([], '10'));

        self::assertFalse($result->isSuccess());
        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertSame('app.validation.alojamiento_opcion', $result->getData('errores')['aloj_check']);
        self::assertSame($solicitud, $result->getData('solicitud'));
        self::assertSame('N', $solicitud->getAlojCheck());
        self::assertSame('N', $solicitud->getAlojNoCheck());
    }

    public function testUpdatesSolicitudWhenDecliningAccommodation(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('10')->willReturn($solicitud);
        $repository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $result = (new SolicitudAlojamientoActionUseCase($repository, $validator))
            ->handle(new SolicitudAlojamientoCommand(['aloj_no_check' => '1'], '10'));

        self::assertTrue($result->isSuccess());
        self::assertSame($solicitud, $result->getData());
        self::assertSame('N', $solicitud->getAlojCheck());
        self::assertSame('S', $solicitud->getAlojNoCheck());
        self::assertTrue($solicitud->alojamientoCompletado());
    }

    public function testUpdatesSolicitudWhenAcceptingAccommodation(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('10')->willReturn($solicitud);
        $repository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $result = (new SolicitudAlojamientoActionUseCase($repository, $validator))
            ->handle(new SolicitudAlojamientoCommand([
                'aloj_check' => '1',
                'aloj_tipo' => 'FAMILIA',
                'aloj_fini' => '2030-07-01',
                'aloj_ffin' => '2030-07-15',
            ], '10'));

        self::assertTrue($result->isSuccess());
        self::assertSame('S', $solicitud->getAlojCheck());
        self::assertSame('FAMILIA', $solicitud->getAlojTipo());
        self::assertSame('2030-07-01', $solicitud->getAlojFini()->format('Y-m-d'));
        self::assertSame('2030-07-15', $solicitud->getAlojFfin()->format('Y-m-d'));
        self::assertSame('N', $solicitud->getAlojFamilia());
        self::assertSame('N', $solicitud->getAlojNoCheck());
    }

    private function solicitud(): Solicitud
    {
        return Solicitud::create(
            '10',
            null,
            null,
            'REF001',
            'NIF',
            '12345678Z',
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
    }

    private function violations(string $message, string $path): ConstraintViolationList
    {
        return new ConstraintViolationList([
            new ConstraintViolation($message, null, [], null, $path, null),
        ]);
    }
}
