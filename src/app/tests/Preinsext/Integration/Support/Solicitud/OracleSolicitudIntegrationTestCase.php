<?php

namespace Tests\Preinsext\Integration\Support\Solicitud;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleConnection;
use Doctrine\Common\Annotations\AnnotationReader;
use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextDocumentacion;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDocumentacion;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextUimp;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleCursoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleDocumentacionRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleSolicitudDocumentacionRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleSolicitudRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleTipoCursoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleUimpRepository;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Validator\Validation;

abstract class OracleSolicitudIntegrationTestCase extends TestCase
{
    /** @var OracleConnection|null */
    protected $connection;
    /** @var OracleSolicitudRepository|null */
    protected $solicitudes;
    /** @var OracleTipoCursoRepository|null */
    protected $tiposCurso;
    /** @var OracleCursoRepository|null */
    protected $cursos;
    /** @var OracleDocumentacionRepository|null */
    protected $documentacion;
    /** @var OracleSolicitudDocumentacionRepository|null */
    protected $solicitudesDocumentacion;
    /** @var OracleUimpRepository|null */
    protected $uimp;
    /** @var string[] */
    private $createdSolicitudIds = [];
    /** @var string[] */
    private $temporaryDirectories = [];

    protected function setUp(): void
    {
        parent::setUp();

        $projectRoot = dirname(__DIR__, 6);
        $envFile = $projectRoot . '/app/tests/.env.test';
        if (is_file($envFile)) {
            (new Dotenv())->usePutenv(true)->overload($envFile);
        }

        if (getenv('PREINSEXT_ORACLE_INTEGRATION') !== '1') {
            self::markTestSkipped('Set PREINSEXT_ORACLE_INTEGRATION=1 in app/tests/.env.test to enable Oracle integration tests.');
        }
        if (!extension_loaded('oci8')) {
            self::markTestSkipped('OCI8 extension is not available.');
        }

        $config = [];
        foreach (['DB_USERNAME', 'DB_PASSWORD', 'DB_HOST', 'DB_CHARSET'] as $name) {
            $value = getenv($name);
            if ($value === false || $value === '') {
                self::markTestSkipped(sprintf('Missing %s environment variable.', $name));
            }
            $config[$name] = $value;
        }

        $this->connection = new OracleConnection([
            'database' => [
                'username' => $config['DB_USERNAME'],
                'password' => $config['DB_PASSWORD'],
                'hostname' => $config['DB_HOST'],
                'char_set' => $config['DB_CHARSET'],
            ],
        ]);

        $languageProvider = $this->createMock(CurrentLangProviderInterface::class);
        $languageProvider->method('currentLang')->willReturn('es');

        $solicitudesDb = new PrextSolicitudes();
        $solicitudesDb->setConnection($this->connection);
        $tiposCursoDb = new PrextTipocurso($languageProvider);
        $tiposCursoDb->setConnection($this->connection);
        $cursosDb = new PrextCursos($languageProvider);
        $cursosDb->setConnection($this->connection);
        $documentacionDb = new PrextDocumentacion($languageProvider);
        $documentacionDb->setConnection($this->connection);
        $solicitudesDocumentacionDb = new PrextSolicitudesDocumentacion($languageProvider);
        $solicitudesDocumentacionDb->setConnection($this->connection);
        $uimpDb = new PrextUimp($languageProvider);
        $uimpDb->setConnection($this->connection);

        $this->solicitudes = new OracleSolicitudRepository($solicitudesDb);
        $this->tiposCurso = new OracleTipoCursoRepository($tiposCursoDb);
        $this->cursos = new OracleCursoRepository($cursosDb);
        $this->documentacion = new OracleDocumentacionRepository($documentacionDb);
        $this->solicitudesDocumentacion = new OracleSolicitudDocumentacionRepository($solicitudesDocumentacionDb);
        $this->uimp = new OracleUimpRepository($uimpDb);
    }

    protected function tearDown(): void
    {
        try {
            $this->deleteTestDocumentsAndSolicitudes();
        } finally {
            if ($this->connection !== null) {
                $this->connection->close();
            }
            parent::tearDown();
        }
    }

    protected function validator()
    {
        return Validation::createValidatorBuilder()
            ->enableAnnotationMapping(true)
            ->setDoctrineAnnotationReader(new AnnotationReader())
            ->getValidator();
    }

    protected function createDraft(?string $academicYear = null): Solicitud
    {
        $academicYear = $academicYear ?: (string) ((int) date('Y') + 1);
        $numdoc = 'IT' . strtoupper(bin2hex(random_bytes(8)));
        $command = new \Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaCommand('NIF', $numdoc, $academicYear, 'es');
        $result = (new \Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaActionUseCase($this->solicitudes))
            ->handle($command);

        self::assertTrue($result->isSuccess(), 'Oracle must create a test draft.');
        $codnum = (string) $result->getData();
        $this->createdSolicitudIds[] = $codnum;
        $solicitud = $this->solicitudes->findOneByCodnum($codnum);
        self::assertNotNull($solicitud, 'The new solicitud must be readable from Oracle.');

        return $solicitud;
    }

    protected function trackSolicitud(string $codnum): void
    {
        if (!in_array($codnum, $this->createdSolicitudIds, true)) {
            $this->createdSolicitudIds[] = $codnum;
        }
    }

    protected function activeTipoFor(string $tipoCodalf, string $academicYear): ?string
    {
        foreach ($this->tiposCurso->findActive($academicYear) as $tipo) {
            if ($tipo->getTipoCodalf() === $tipoCodalf && $tipo->getCodnum() !== null) {
                return $tipo->getCodnum();
            }
        }

        return null;
    }

    protected function activeCourse(string $tipoCodalf)
    {
        $firstYear = (int) date('Y') - 1;
        for ($year = $firstYear; $year <= $firstYear + 5; $year++) {
            foreach ($this->cursos->findByAnyAnyacaTipoCodalf((string) $year, $tipoCodalf) as $curso) {
                if ($curso->getCodnum() !== null) {
                    return $curso;
                }
            }
        }

        self::markTestSkipped(sprintf('No active course fixture is available for type %s.', $tipoCodalf));
    }

    protected function activeAccommodationType(): string
    {
        $items = $this->uimp->findAllAlojamiento();
        if (count($items) === 0 || empty($items[0]->tipo)) {
            self::markTestSkipped('No active accommodation type is available in Oracle.');
        }

        return (string) $items[0]->tipo;
    }

    protected function activePaymentMethod(): string
    {
        $items = $this->uimp->findAllMetodosPago();
        if (count($items) === 0 || empty($items[0]->codalf)) {
            self::markTestSkipped('No payment method is available in Oracle.');
        }

        return (string) $items[0]->codalf;
    }

    protected function temporaryUploadDirectory(): string
    {
        $directory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'preinsext-integration-' . bin2hex(random_bytes(8));
        $this->temporaryDirectories[] = $directory;

        return $directory;
    }

    protected function configuredDocumentType(string $codalf): ?Documentacion
    {
        $document = $this->documentacion->findOneDocumentacionByCodalf($codalf);
        if (!$document instanceof Documentacion
            || !$document->getAllowedTypes()
            || !$document->getCfgFileMaxsize()
        ) {
            return null;
        }

        return $document;
    }

    private function deleteTestDocumentsAndSolicitudes(): void
    {
        if ($this->solicitudes === null) {
            return;
        }

        foreach (array_reverse($this->createdSolicitudIds) as $codnum) {
            // The package procedure removes the draft and its linked document rows.
            $this->solicitudes->borrarSolicitud($codnum);
        }

        foreach ($this->temporaryDirectories as $directory) {
            if (!is_dir($directory)) {
                continue;
            }
            foreach (glob($directory . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
            @rmdir($directory);
        }
    }
}
