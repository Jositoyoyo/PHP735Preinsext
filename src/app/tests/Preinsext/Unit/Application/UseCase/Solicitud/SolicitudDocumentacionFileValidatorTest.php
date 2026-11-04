<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Service\Solicitud\SolicitudDocumentacionFileValidator;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Application/UseCase/Solicitud/SolicitudDocumentacionFileValidatorTest.php --do-not-cache-result
class SolicitudDocumentacionFileValidatorTest extends TestCase
{
    /** @var string[] */
    private $temporaryFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    public function testAcceptsPdfWithinConfiguredSize(): void
    {
        $repository = new DocumentacionValidationRepository('pdf', '2048');
        $validator = new SolicitudDocumentacionFileValidator($repository);

        $errors = $validator->validate(new SolicitudDocumentacionCommand(
            '10',
            sys_get_temp_dir(),
            ['metodo_pago' => 'T'],
            ['doc_dni' => $this->uploadedFile('dni.pdf', 1024)]
        ));

        self::assertSame([], $errors);
        self::assertSame(['doc_dni'], $repository->lookups);
    }

    public function testRejectsNotAllowedExtension(): void
    {
        $validator = new SolicitudDocumentacionFileValidator(
            new DocumentacionValidationRepository('pdf', '2048')
        );

        $errors = $validator->validate(new SolicitudDocumentacionCommand(
            '10',
            sys_get_temp_dir(),
            ['metodo_pago' => 'T'],
            ['doc_dni' => $this->uploadedFile('dni.jpg', 1024)]
        ));

        self::assertSame(
            ['doc_dni' => 'app.validation.archivo_formato_no_permitido'],
            $errors
        );
    }

    public function testRejectsFileLargerThanConfiguredSize(): void
    {
        $validator = new SolicitudDocumentacionFileValidator(
            new DocumentacionValidationRepository('pdf', '2048')
        );

        $errors = $validator->validate(new SolicitudDocumentacionCommand(
            '10',
            sys_get_temp_dir(),
            ['metodo_pago' => 'T'],
            ['doc_dni' => $this->uploadedFile('dni.pdf', (2048 * 1024) + 1)]
        ));

        self::assertSame(
            ['doc_dni' => 'app.validation.archivo_tamano_no_permitido'],
            $errors
        );
    }

    public function testDoesNotValidateEmptyFileFields(): void
    {
        $validator = new SolicitudDocumentacionFileValidator(
            new DocumentacionValidationRepository(null, null)
        );

        $errors = $validator->validate(new SolicitudDocumentacionCommand(
            '10',
            sys_get_temp_dir(),
            ['metodo_pago' => 'T']
        ));

        self::assertSame([], $errors);
    }

    public function testRejectsUploadedFileWithoutDocumentConfiguration(): void
    {
        $validator = new SolicitudDocumentacionFileValidator(
            new DocumentacionValidationRepository(null, null)
        );

        $errors = $validator->validate(new SolicitudDocumentacionCommand(
            '10',
            sys_get_temp_dir(),
            ['metodo_pago' => 'T'],
            ['doc_dni' => $this->uploadedFile('dni.pdf', 1024)]
        ));

        self::assertSame(
            ['doc_dni' => 'app.validation.archivo_configuracion_no_encontrada'],
            $errors
        );
    }

    public function testRejectsInvalidUploadBeforeLookingUpDocumentConfiguration(): void
    {
        $repository = new DocumentacionValidationRepository('pdf', '2048');
        $path = tempnam(sys_get_temp_dir(), 'preinsext-invalid-upload-');
        if ($path === false) {
            throw new \RuntimeException('No se pudo crear fichero temporal para el test.');
        }
        $this->temporaryFiles[] = $path;
        file_put_contents($path, 'partial');

        $errors = (new SolicitudDocumentacionFileValidator($repository))->validate(
            new SolicitudDocumentacionCommand(
                '10',
                sys_get_temp_dir(),
                ['metodo_pago' => 'T'],
                ['doc_dni' => new UploadedFile($path, 'dni.pdf', null, UPLOAD_ERR_PARTIAL, true)]
            )
        );

        self::assertSame(['doc_dni' => 'app.validation.archivo_no_valido'], $errors);
        self::assertSame([], $repository->lookups);
    }

    public function testRejectsIncompleteOrMalformedDocumentConfiguration(): void
    {
        foreach ([['', '2048'], ['pdf', 'not-a-size']] as $configuration) {
            $errors = (new SolicitudDocumentacionFileValidator(
                new DocumentacionValidationRepository($configuration[0], $configuration[1])
            ))->validate(new SolicitudDocumentacionCommand(
                '10',
                sys_get_temp_dir(),
                ['metodo_pago' => 'T'],
                ['doc_dni' => $this->uploadedFile('dni.pdf', 1024)]
            ));

            self::assertSame(
                ['doc_dni' => 'app.validation.archivo_configuracion_no_encontrada'],
                $errors
            );
        }
    }

    public function testRejectsZeroByteFile(): void
    {
        $errors = (new SolicitudDocumentacionFileValidator(
            new DocumentacionValidationRepository('pdf', '2048')
        ))->validate(new SolicitudDocumentacionCommand(
            '10',
            sys_get_temp_dir(),
            ['metodo_pago' => 'T'],
            ['doc_dni' => $this->uploadedFile('dni.pdf', 0)]
        ));

        self::assertSame(
            ['doc_dni' => 'app.validation.archivo_tamano_no_permitido'],
            $errors
        );
    }

    public function testValidatesBothDocumentFieldsIndependently(): void
    {
        $repository = new DocumentacionValidationRepository('pdf', '2048');
        $errors = (new SolicitudDocumentacionFileValidator($repository))->validate(
            new SolicitudDocumentacionCommand(
                '10',
                sys_get_temp_dir(),
                ['metodo_pago' => 'T'],
                [
                    'doc_dni' => $this->uploadedFile('dni.pdf', 1024),
                    'doc_autorizacion' => $this->uploadedFile('autorizacion.jpg', 1024),
                ]
            )
        );

        self::assertSame(
            ['doc_autorizacion' => 'app.validation.archivo_formato_no_permitido'],
            $errors
        );
        self::assertSame(['doc_dni', 'doc_autorizacion'], $repository->lookups);
    }

    private function uploadedFile(string $originalName, int $bytes): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'preinsext-doc-');
        if ($path === false) {
            throw new \RuntimeException('No se pudo crear fichero temporal para el test.');
        }

        file_put_contents($path, str_repeat('a', $bytes));
        $this->temporaryFiles[] = $path;

        return new UploadedFile($path, $originalName, null, UPLOAD_ERR_OK, true);
    }
}

class DocumentacionValidationRepository implements DocumentacionRepositoryInterface
{
    /** @var string|null */
    private $allowedTypes;

    /** @var string|null */
    private $maxSizeKb;

    /** @var string[] */
    public $lookups = [];

    public function __construct(?string $allowedTypes, ?string $maxSizeKb)
    {
        $this->allowedTypes = $allowedTypes;
        $this->maxSizeKb = $maxSizeKb;
    }

    public function findDocumentacionBySolCodnum(string $solCodnum): array
    {
        return [];
    }

    public function findOneDocumentacionByCodalf(string $codalf): ?Documentacion
    {
        $this->lookups[] = $codalf;
        if ($this->allowedTypes === null || $this->maxSizeKb === null) {
            return null;
        }

        return Documentacion::create(
            null,
            null,
            $codalf === 'doc_dni' ? '1' : '2',
            null,
            null,
            null,
            null,
            null,
            $codalf,
            $this->allowedTypes,
            $this->maxSizeKb,
            null,
            null,
            'N',
            'S',
            'S',
            '1'
        );
    }

    public function findOneDocumentacionBySolCodnumAndDocCodnum(string $solCodnum, string $docCodnum): ?Documentacion
    {
        return null;
    }

    public function findOneDocumentacionBySolCodnumAndCodalf(string $solCodnum, string $codalf): ?Documentacion
    {
        return null;
    }

    public function findOneDocumentacionByCodnum(string $codnum): ?Documentacion
    {
        return null;
    }

    public function findOneDocumentacionByCodnumAndSolCodnum(string $codnum, string $solCodnum): ?Documentacion
    {
        return null;
    }

    public function insertarDocumentacion(Documentacion $documentacion): void
    {
    }

    public function actualizarDocumentacion(Documentacion $documentacion): void
    {
    }

    public function borrarDocumentacion(Documentacion $documentacion): void
    {
    }
}
