<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use Base\Shared\Contract\FileSystem\FileStorageInterface;
use Base\Shared\Contract\FileSystem\StoredFile;
use PHPUnit\Framework\TestCase;
use Preinsext\Application\Service\Solicitud\SolicitudDocumentacionService;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudesDocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class SolicitudDocumentacionServiceTest extends TestCase
{
    /** @var string[] */
    private $uploadPaths = [];

    protected function tearDown(): void
    {
        foreach ($this->uploadPaths as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        parent::tearDown();
    }

    public function testNoUploadAndDeleteActionsDoNotTouchUnrelatedDocuments(): void
    {
        $solicitud = $this->solicitud();
        $solicitudDocs = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $solicitudDocs->expects(self::exactly(8))->method('findOneDocumentacionBySolCodnumAndCodalf')
            ->willReturn(null);
        $solicitudDocs->expects(self::never())->method('insertarDocumentacion');
        $solicitudDocs->expects(self::never())->method('actualizarDocumentacion');
        $solicitudDocs->expects(self::never())->method('borrarDocumentacion');
        $types = $this->createMock(DocumentacionRepositoryInterface::class);
        $types->expects(self::never())->method('findOneDocumentacionByCodalf');
        $storage = $this->createMock(FileStorageInterface::class);
        $storage->expects(self::never())->method('save');
        $storage->expects(self::never())->method('delete');
        $service = $this->service($solicitudDocs, $types, $storage);

        $service->gestionarDocumentacion($solicitud, new SolicitudDocumentacionCommand('10', '/tmp'));
        foreach (['delete', 'eliminar', 'borrar'] as $action) {
            $service->gestionarDocumentacion($solicitud, new SolicitudDocumentacionCommand('10', '/tmp', [
                'doc_dni_action' => $action, 'doc_autorizacion_action' => $action,
            ]));
        }
    }

    public function testActualizaSolicitudDelegatesToSolicitudRepository(): void
    {
        $solicitud = $this->solicitud();
        $solicitudRepository = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudRepository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);

        $service = new SolicitudDocumentacionService(
            $solicitudRepository,
            $this->createMock(DocumentacionRepositoryInterface::class),
            $this->createMock(SolicitudesDocumentacionRepositoryInterface::class),
            $this->createMock(FileStorageInterface::class)
        );

        $service->actualizarSolicitud($solicitud);
    }

    public function testDeleteActionsRemoveExistingFilesAndRecords(): void
    {
        $solicitud = $this->solicitud();
        $dni = Documentacion::nuevo('10', 'DOC-DNI', 'dni.pdf', 'pdf', 'dni.pdf', '/uploads', '/uploads/dni.pdf');
        $aut = Documentacion::nuevo('10', 'DOC-AUT', 'aut.pdf', 'pdf', 'aut.pdf', '/uploads', null);
        $solicitudDocs = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $solicitudDocs->method('findOneDocumentacionBySolCodnumAndCodalf')
            ->willReturnOnConsecutiveCalls($dni, $aut);
        $solicitudDocs->expects(self::exactly(2))->method('borrarDocumentacion')->withConsecutive([$dni], [$aut]);
        $storage = $this->createMock(FileStorageInterface::class);
        $storage->expects(self::once())->method('delete')->with('/uploads/dni.pdf');

        $this->service($solicitudDocs, $this->createMock(DocumentacionRepositoryInterface::class), $storage)
            ->gestionarDocumentacion($solicitud, new SolicitudDocumentacionCommand('10', '/tmp', [
                'doc_dni_action' => 'remove', 'doc_autorizacion_action' => 'delete',
            ]));
    }

    public function testNewUploadIsSavedAndInsertedWhenDocumentTypeExists(): void
    {
        $solicitud = $this->solicitud();
        $file = $this->uploadedFile('dni.pdf');
        $docType = Documentacion::create(null, null, 'DOC-DNI', null, null, null, null, null, 'DNI', null, null, null, null, null, null, null, null);
        $solicitudDocs = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $solicitudDocs->method('findOneDocumentacionBySolCodnumAndCodalf')->willReturn(null);
        $solicitudDocs->expects(self::once())->method('insertarDocumentacion')->with(self::callback(function (Documentacion $saved): bool {
            self::assertSame('10', $saved->getSolCodnum());
            self::assertSame('DOC-DNI', $saved->getDocCodnum());
            self::assertSame('dni.pdf', $saved->getFileName());
            self::assertSame('pdf', $saved->getFileType());
            self::assertSame('/uploads/dni.pdf', $saved->getFullPath());
            return true;
        }));
        $types = $this->createMock(DocumentacionRepositoryInterface::class);
        $types->method('findOneDocumentacionByCodalf')->willReturn($docType);
        $storage = $this->createMock(FileStorageInterface::class);
        $storage->expects(self::once())->method('save')->with(
            $file,
            self::callback(static function (string $fileName): bool { return strpos($fileName, '10_doc_dni_') === 0; }),
            '/tmp'
        )->willReturn(new StoredFile('dni.pdf', 'name', 'dni.pdf', 'pdf', '/uploads', '/uploads', '/uploads/dni.pdf', 123));

        $this->service($solicitudDocs, $types, $storage)->gestionarDocumentacion(
            $solicitud,
            new SolicitudDocumentacionCommand('10', '/tmp', [], ['doc_dni' => $file])
        );
    }

    public function testNewAuthorizationUploadIsSavedAndInsertedWithAuthorizationType(): void
    {
        $solicitud = $this->solicitud();
        $file = $this->uploadedFile('autorizacion.pdf');
        $docType = Documentacion::create(null, null, 'DOC-AUT', null, null, null, null, null, 'AUT', null, null, null, null, null, null, null, null);
        $solicitudDocs = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $solicitudDocs->method('findOneDocumentacionBySolCodnumAndCodalf')->willReturn(null);
        $solicitudDocs->expects(self::once())->method('insertarDocumentacion')->with(self::callback(function (Documentacion $saved): bool {
            self::assertSame('10', $saved->getSolCodnum());
            self::assertSame('DOC-AUT', $saved->getDocCodnum());
            self::assertSame('autorizacion.pdf', $saved->getFileName());
            self::assertSame('pdf', $saved->getFileType());
            return true;
        }));
        $types = $this->createMock(DocumentacionRepositoryInterface::class);
        $types->expects(self::once())->method('findOneDocumentacionByCodalf')
            ->with('doc_autorizacion')->willReturn($docType);
        $storage = $this->createMock(FileStorageInterface::class);
        $storage->expects(self::once())->method('save')->with(
            $file,
            self::callback(static function (string $fileName): bool { return strpos($fileName, '10_doc_autorizacion_') === 0; }),
            '/tmp'
        )->willReturn(new StoredFile('autorizacion.pdf', 'name', 'autorizacion.pdf', 'pdf', '/uploads', '/uploads', '/uploads/autorizacion.pdf', 123));

        $this->service($solicitudDocs, $types, $storage)->gestionarDocumentacion(
            $solicitud,
            new SolicitudDocumentacionCommand('10', '/tmp', [], ['doc_autorizacion' => $file])
        );
    }

    public function testUploadReplacesExistingFileAndKeepsDocumentCode(): void
    {
        $solicitud = $this->solicitud();
        $existing = Documentacion::nuevo('10', 'DOC-EXISTENTE', 'old.pdf', 'pdf', 'old.pdf', '/uploads', '/uploads/old.pdf');
        $file = $this->uploadedFile('new.pdf');
        $solicitudDocs = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $solicitudDocs->method('findOneDocumentacionBySolCodnumAndCodalf')->willReturnOnConsecutiveCalls($existing, null);
        $solicitudDocs->expects(self::once())->method('actualizarDocumentacion')->with(self::callback(function (Documentacion $saved): bool {
            self::assertSame('DOC-EXISTENTE', $saved->getDocCodnum());
            self::assertSame('new.pdf', $saved->getFileName());
            return true;
        }));
        $storage = $this->createMock(FileStorageInterface::class);
        $storage->expects(self::once())->method('delete')->with('/uploads/old.pdf');
        $storage->expects(self::once())->method('save')->willReturn(
            new StoredFile('new.pdf', 'name', 'new.pdf', 'pdf', '/uploads', '/uploads', '/uploads/new.pdf', 100)
        );

        $this->service($solicitudDocs, $this->createMock(DocumentacionRepositoryInterface::class), $storage)
            ->gestionarDocumentacion($solicitud, new SolicitudDocumentacionCommand('10', '/tmp', [], ['doc_dni' => $file]));
    }

    public function testUploadIsIgnoredIfNeitherExistingDocumentNorTypeMetadataExists(): void
    {
        $solicitudDocs = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $solicitudDocs->method('findOneDocumentacionBySolCodnumAndCodalf')->willReturn(null);
        $solicitudDocs->expects(self::never())->method('insertarDocumentacion');
        $types = $this->createMock(DocumentacionRepositoryInterface::class);
        $types->method('findOneDocumentacionByCodalf')->willReturn(null);
        $storage = $this->createMock(FileStorageInterface::class);
        $storage->expects(self::never())->method('save');

        $this->service($solicitudDocs, $types, $storage)->gestionarDocumentacion(
            $this->solicitud(), new SolicitudDocumentacionCommand('10', '/tmp', [], ['doc_dni' => $this->uploadedFile('dni.pdf')])
        );
    }

    private function service(
        SolicitudesDocumentacionRepositoryInterface $solicitudDocs,
        DocumentacionRepositoryInterface $types,
        FileStorageInterface $storage
    ): SolicitudDocumentacionService {
        return new SolicitudDocumentacionService(
            $this->createMock(SolicitudRepositoryInterface::class), $types, $solicitudDocs, $storage
        );
    }

    private function solicitud(): Solicitud
    {
        return Solicitud::create(
            '10', null, null, 'REF1', 'NIF', '12345678Z', null, null, null, null,
            null, null, null, null, null, null, null, null, null, null, null, null,
            null, null, null, null, null, null, null, null, null, null, null, null,
            null, null, '2026', null, null, null, 'B', null, null, null
        );
    }

    private function uploadedFile(string $name): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'preinsext-upload-');
        file_put_contents($path, 'test upload');
        $this->uploadPaths[] = $path;

        return new UploadedFile($path, $name, 'application/pdf', null, true);
    }
}
