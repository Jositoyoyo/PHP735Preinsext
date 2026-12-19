<?php

namespace Tests\Backoffice\Integration\Support\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoDetailRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoListRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoRepository;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleConnection;
use Doctrine\Common\Annotations\AnnotationReader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Validator\Validation;

abstract class OraclePeriodoIntegrationTestCase extends TestCase
{
    /** @var OracleConnection|null */
    protected $connection;

    /** @var OraclePeriodoRepository|null */
    protected $repository;

    /** @var OraclePeriodoDetailRepository|null */
    protected $detailRepository;

    /** @var OraclePeriodoListRepository|null */
    protected $listRepository;

    /** @var string|null */
    private $previousOpenPeriodoId;

    /** @var string|null */
    private $testPeriodoIdForOpenState;

    /** @var bool */
    private $openPeriodoStateCaptured = false;

    protected function setUp(): void
    {
        parent::setUp();

        $projectRoot = dirname(__DIR__, 6);
        $envFile = $projectRoot . '/app/tests/.env.test';
        if (is_file($envFile)) {
            (new Dotenv())->usePutenv(true)->overload($envFile);
        }

        if (getenv('PREINSEXT_ORACLE_INTEGRATION') !== '1') {
            self::markTestSkipped('Set PREINSEXT_ORACLE_INTEGRATION=1 in .env.test to enable Oracle integration tests.');
        }

        if (!extension_loaded('oci8')) {
            self::markTestSkipped('OCI8 extension is not available.');
        }

        foreach (['DB_USERNAME', 'DB_PASSWORD', 'DB_HOST', 'DB_CHARSET'] as $name) {
            if (!$this->env($name)) {
                self::markTestSkipped(sprintf('Missing %s environment variable.', $name));
            }
        }

        $this->connection = new OracleConnection([
            'database' => [
                'username' => $this->env('DB_USERNAME'),
                'password' => $this->env('DB_PASSWORD'),
                'hostname' => $this->env('DB_HOST'),
                'char_set' => $this->env('DB_CHARSET'),
            ],
        ]);

        $periodos = new PrextPeriodos();
        $periodos->setConnection($this->connection);
        $this->repository = new OraclePeriodoRepository($periodos);
        $this->detailRepository = new OraclePeriodoDetailRepository($periodos);
        $this->listRepository = new OraclePeriodoListRepository($periodos);
    }

    protected function tearDown(): void
    {
        try {
            $this->restoreOpenPeriodoState();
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

    protected function createTestPeriodo(string $label): Periodo
    {
        $data = $this->uniquePeriodoData($label);
        $periodo = $this->repository->create(Periodo::add(
            $data['descripcion'],
            $data['fechaDesde'],
            $data['fechaHasta'],
            $data['anyoAcademico']
        ));

        self::assertInstanceOf(Periodo::class, $periodo, 'Oracle must return the newly created periodo.');

        return $periodo;
    }

    protected function uniqueDescription(string $label): string
    {
        return 'Test ' . $label . ' ' . bin2hex(random_bytes(8));
    }

    /**
     * @return array{descripcion: string, anyoAcademico: string, fechaDesde: string, fechaHasta: string}
     */
    protected function uniquePeriodoData(string $label): array
    {
        $academicYear = sprintf('%04d-%02d', random_int(2100, 9999), random_int(0, 99));
        $dateYear = (string) random_int(2000, 2049);

        return [
            'descripcion' => $this->uniqueDescription($label),
            'anyoAcademico' => $academicYear,
            'fechaDesde' => $dateYear . '-01-01',
            'fechaHasta' => $dateYear . '-12-31',
        ];
    }

    /**
     * Captures the current open period before a test changes open status.
     * The Oracle adapter can restore at most one open period because opening
     * any period closes all of them first.
     */
    protected function captureOpenPeriodoState(): ?string
    {
        $openPeriodos = $this->repository->findOpen();
        if (count($openPeriodos) > 1) {
            self::markTestSkipped('Cannot safely test period opening while more than one period is open.');
        }

        $this->openPeriodoStateCaptured = true;
        $this->previousOpenPeriodoId = count($openPeriodos) === 1
            ? $openPeriodos[0]->getCodnum()
            : null;

        return $this->previousOpenPeriodoId;
    }

    protected function registerPeriodoForOpenStateRestore(string $codnum): void
    {
        $this->testPeriodoIdForOpenState = $codnum;
    }

    protected function restoreOpenPeriodoState(): void
    {
        if (!$this->openPeriodoStateCaptured || $this->repository === null) {
            return;
        }

        if ($this->testPeriodoIdForOpenState !== null) {
            $testPeriodo = $this->repository->findById($this->testPeriodoIdForOpenState);
            if ($testPeriodo !== null && $testPeriodo->isAbierto()) {
                $this->repository->close($this->testPeriodoIdForOpenState);
            }
        }

        if ($this->previousOpenPeriodoId !== null) {
            $previousPeriodo = $this->repository->findById($this->previousOpenPeriodoId);
            if ($previousPeriodo !== null && !$previousPeriodo->isAbierto()) {
                $this->repository->open($this->previousOpenPeriodoId);
            }
        }

        $this->openPeriodoStateCaptured = false;
        $this->testPeriodoIdForOpenState = null;
        $this->previousOpenPeriodoId = null;
    }

    private function env(string $name): ?string
    {
        $value = getenv($name);

        return $value === false || $value === '' ? null : $value;
    }
}
