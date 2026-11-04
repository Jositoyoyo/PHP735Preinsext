<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Console\Infrastructure\FileSystem\LocalFileSystemStorage;
use Preinsext\Application\Service\Solicitud\SolicitudDocumentacionFileValidator;
use Preinsext\Application\Service\Solicitud\SolicitudDocumentacionService;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Integration/Application/UseCase/Solicitud/SolicitudDocumentacionActionUseCaseIntegrationTest.php --do-not-cache-result
class SolicitudDocumentacionActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testValidatesAndPersistsPaymentAndUploadedDocument(): void
    {
        $draft = $this->createDraft();
        $paymentMethod = $this->activePaymentMethod();
        $documentType = $this->configuredDocumentType('doc_dni');
        if ($documentType === null) {
            self::markTestSkipped('Oracle has no configured doc_dni document type for upload integration.');
        }

        $allowedTypes = preg_split('/[\s,;|]+/', strtolower((string) $documentType->getAllowedTypes()));
        $extension = trim((string) ($allowedTypes[0] ?? ''), ". \t\n\r\0\x0B");
        if ($extension === '') {
            self::markTestSkipped('The Oracle doc_dni configuration has no allowed file extension.');
        }

        $uploadDir = $this->temporaryUploadDirectory();
        mkdir($uploadDir, 0777, true);
        $source = $uploadDir . DIRECTORY_SEPARATOR . 'integration.' . $extension;
        file_put_contents($source, '%PDF-1.4 integration test upload');
        $file = new UploadedFile($source, 'documento.' . $extension, 'application/pdf', null, true);
        $service = new SolicitudDocumentacionService(
            $this->solicitudes,
            $this->documentacion,
            $this->solicitudesDocumentacion,
            new LocalFileSystemStorage()
        );
        $fileValidator = new SolicitudDocumentacionFileValidator($this->documentacion);
        $useCase = new SolicitudDocumentacionActionUseCase(
            $this->solicitudes,
            $this->validator(),
            $service,
            $fileValidator
        );
        $result = $useCase->handle(new SolicitudDocumentacionCommand(
            $draft->getCodnum(),
            $uploadDir,
            ['metodo_pago' => $paymentMethod],
            ['doc_dni' => $file]
        ));

        self::assertTrue($result->isSuccess(), $result->getMessage());
        $persisted = $this->solicitudes->findOneByCodnum($draft->getCodnum());
        self::assertSame($paymentMethod, $persisted->getMetodoPago());
        $persistedDocument = $this->solicitudesDocumentacion->findOneDocumentacionBySolCodnumAndCodalf(
            $draft->getCodnum(),
            'doc_dni'
        );
        self::assertNotNull($persistedDocument);
        self::assertFileExists($persistedDocument->getFullPath());

        $firstPath = $persistedDocument->getFullPath();
        $replacementSource = $uploadDir . DIRECTORY_SEPARATOR . 'replacement.' . $extension;
        $replacementContents = '%PDF-1.4 integration replacement upload';
        file_put_contents($replacementSource, $replacementContents);
        $replacementResult = $useCase->handle(new SolicitudDocumentacionCommand(
            $draft->getCodnum(),
            $uploadDir,
            ['metodo_pago' => $paymentMethod],
            ['doc_dni' => new UploadedFile(
                $replacementSource,
                'documento-reemplazo.' . $extension,
                'application/pdf',
                null,
                true
            )]
        ));

        self::assertTrue($replacementResult->isSuccess(), $replacementResult->getMessage());
        $replacedDocument = $this->solicitudesDocumentacion->findOneDocumentacionBySolCodnumAndCodalf(
            $draft->getCodnum(),
            'doc_dni'
        );
        self::assertNotNull($replacedDocument);
        self::assertSame('documento-reemplazo.' . $extension, $replacedDocument->getFileName());
        self::assertFileExists($replacedDocument->getFullPath());
        self::assertSame($replacementContents, file_get_contents($replacedDocument->getFullPath()));
        if ($replacedDocument->getFullPath() !== $firstPath) {
            self::assertFileNotExists($firstPath);
        }

        $deleteResult = $useCase->handle(new SolicitudDocumentacionCommand(
            $draft->getCodnum(),
            $uploadDir,
            ['metodo_pago' => $paymentMethod, 'doc_dni_action' => 'delete']
        ));

        self::assertTrue($deleteResult->isSuccess(), $deleteResult->getMessage());
        self::assertFileNotExists($replacedDocument->getFullPath());
        self::assertNull($this->solicitudesDocumentacion->findOneDocumentacionBySolCodnumAndCodalf(
            $draft->getCodnum(),
            'doc_dni'
        ));
    }

    public function testRejectsMissingPaymentMethodWithoutPersisting(): void
    {
        $draft = $this->createDraft();
        $service = new SolicitudDocumentacionService(
            $this->solicitudes,
            $this->documentacion,
            $this->solicitudesDocumentacion,
            new LocalFileSystemStorage()
        );
        $useCase = new SolicitudDocumentacionActionUseCase(
            $this->solicitudes,
            $this->validator(),
            $service,
            new SolicitudDocumentacionFileValidator($this->documentacion)
        );
        $result = $useCase->handle(new SolicitudDocumentacionCommand($draft->getCodnum(), $this->temporaryUploadDirectory()));

        self::assertFalse($result->isSuccess());
        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertNull($this->solicitudes->findOneByCodnum($draft->getCodnum())->getMetodoPago());
    }
}
