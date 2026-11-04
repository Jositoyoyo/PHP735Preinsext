<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\UseCase\Solicitud\DatosPersonales\SolicitudDatosPersonalesCommand;
use Preinsext\Application\UseCase\Solicitud\DatosPersonales\SolicitudDatosPersonalesActionUseCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SolicitudDatosPersonalesActionUseCaseTest extends TestCase
{
    public function testReturnsInvalidWhenSolicitudDoesNotExist(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())->method('findOneByCodnum')->with('10')->willReturn(null);
        $repository->expects(self::never())->method('actualizarSolicitud');

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::never())->method('validate');

        $result = (new SolicitudDatosPersonalesActionUseCase($validator, $repository))
            ->handle(new SolicitudDatosPersonalesCommand($this->validData(), '10'));

        self::assertFalse($result->isSuccess());
        self::assertSame('common.solicitud_no_encontrado', $result->getMessage());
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
            ->willReturn($this->violations('email_confirmacion.invalid', 'email_confirmacion'));

        $data = $this->validData();
        $data['email_confirmacion'] = 'otra@example.test';

        $result = (new SolicitudDatosPersonalesActionUseCase($validator, $repository))
            ->handle(new SolicitudDatosPersonalesCommand($data, '10'));

        self::assertFalse($result->isSuccess());
        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertSame('email_confirmacion.invalid', $result->getData('errores')['email_confirmacion']);
        self::assertSame($solicitud, $result->getData('solicitud'));
        self::assertSame('Ana', $solicitud->getNombre());
        self::assertSame('Lopez', $solicitud->getApellidos());
    }

    public function testUpdatesSolicitudWhenDataIsValid(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('10')->willReturn($solicitud);
        $repository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $result = (new SolicitudDatosPersonalesActionUseCase($validator, $repository))
            ->handle(new SolicitudDatosPersonalesCommand($this->validData(), '10'));

        self::assertTrue($result->isSuccess());
        self::assertSame($solicitud, $result->getData());
        self::assertSame('Ana', $solicitud->getNombre());
        self::assertSame('Lopez', $solicitud->getApellidos());
        self::assertSame('D', $solicitud->getSexo());
        self::assertSame('ana@example.test', $solicitud->getEmail());
        self::assertSame('600000000', $solicitud->getMovil());
        self::assertSame('28001', $solicitud->getCpodom());
        self::assertSame('2000-01-01', $solicitud->getDatnacto()->format('Y-m-d'));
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

    private function validData(): array
    {
        return [
            'tipodoc' => 'NIF',
            'numdoc' => '12345678Z',
            'nombre' => 'Ana',
            'apellidos' => 'Lopez',
            'sexo' => 'D',
            'datnacto' => '2000-01-01',
            'pai_nacional' => 'ES',
            'ocupacion' => 'Estudiante',
            'domdom' => 'Calle Mayor',
            'pai_dom' => 'ES',
            'prvdom' => '28',
            'cpodom' => '28001',
            'pre_telefono' => '34',
            'telefono' => '910000000',
            'pre_movil' => '34',
            'movil' => '600000000',
            'email' => 'ana@example.test',
            'email_confirmacion' => 'ana@example.test',
            'nivel_espanol' => 'B2',
            'justi_estudio' => 'S',
            'tiempo_estudio' => '2',
            'como_conoce' => 'web',
        ];
    }

    private function violations(string $message, string $path): ConstraintViolationList
    {
        return new ConstraintViolationList([
            new ConstraintViolation($message, null, [], null, $path, null),
        ]);
    }
}
