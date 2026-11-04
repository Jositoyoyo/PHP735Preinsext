<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Solicitud\ISolicitudDocumentacionService;
use Preinsext\Application\Service\Solicitud\SolicitudDocumentacionFileValidator;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SolicitudDocumentacionActionUseCaseTest extends TestCase
{
    public function testReturnsNotFoundWithoutValidatingOrUpdating(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneBorradorByCodnum')->willReturn(null);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::never())->method('validate');
        $service = $this->createMock(ISolicitudDocumentacionService::class);

        $result = $this->useCase($repository, $validator, $service)->handle($this->command());

        self::assertSame('app.validation.solicitud_no_encontrada', $result->getMessage());
        $service->expects(self::never())->method('actualizarSolicitud');
    }

    public function testReturnsCommandValidationErrorsBeforeCheckingUploadedFiles(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneBorradorByCodnum')->willReturn($solicitud);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList([
            new ConstraintViolation('documentos.metodo_pago_obligatorio', null, [], null, 'metodo_pago', null),
        ]));
        $service = $this->createMock(ISolicitudDocumentacionService::class);
        $service->expects(self::never())->method('actualizarSolicitud');

        $result = $this->useCase($repository, $validator, $service)->handle(
            new SolicitudDocumentacionCommand('10', '/tmp')
        );

        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertSame('documentos.metodo_pago_obligatorio', $result->getData('errores')['metodo_pago']);
        self::assertSame($solicitud, $result->getData('solicitud'));
    }

    public function testReturnsFileValidationErrorsWithoutPersisting(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneBorradorByCodnum')->willReturn($solicitud);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $service = $this->createMock(ISolicitudDocumentacionService::class);
        $service->expects(self::never())->method('actualizarSolicitud');
        $fileValidator = $this->createMock(SolicitudDocumentacionFileValidator::class);
        $fileValidator->method('validate')->willReturn(['doc_dni' => 'app.validation.archivo_configuracion_no_encontrada']);

        $result = (new SolicitudDocumentacionActionUseCase($repository, $validator, $service, $fileValidator))
            ->handle($this->command());

        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertSame('app.validation.archivo_configuracion_no_encontrada', $result->getData('errores')['doc_dni']);
    }

    public function testValidDataPersistsSolicitudAndDelegatesDocumentManagement(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneBorradorByCodnum')->willReturn($solicitud);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $service = $this->createMock(ISolicitudDocumentacionService::class);
        $service->expects(self::once())->method('actualizarSolicitud')->with($solicitud);
        $service->expects(self::once())->method('gestionarDocumentacion')->with($solicitud, self::isInstanceOf(SolicitudDocumentacionCommand::class));
        $fileValidator = $this->createMock(SolicitudDocumentacionFileValidator::class);
        $fileValidator->method('validate')->willReturn([]);

        $result = (new SolicitudDocumentacionActionUseCase($repository, $validator, $service, $fileValidator))
            ->handle($this->command(['metodo_pago' => 'TARJETA']));

        self::assertTrue($result->isSuccess());
        self::assertSame($solicitud, $result->getData());
        self::assertSame('TARJETA', $solicitud->getMetodoPago());
    }

    private function useCase($repository, $validator, $service): SolicitudDocumentacionActionUseCase
    {
        return new SolicitudDocumentacionActionUseCase(
            $repository,
            $validator,
            $service,
            new SolicitudDocumentacionFileValidator($this->createMock(DocumentacionRepositoryInterface::class))
        );
    }

    private function command(array $data = []): SolicitudDocumentacionCommand
    {
        return new SolicitudDocumentacionCommand('10', '/tmp', $data);
    }

    private function solicitud(): Solicitud
    {
        return Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF1');
    }
}
