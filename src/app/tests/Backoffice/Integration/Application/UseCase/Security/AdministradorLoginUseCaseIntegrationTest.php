<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Security;

use Backoffice\Application\UseCase\Security\Login\AdministradorLoginCommand;
use Backoffice\Application\UseCase\Security\Login\AdministradorLoginUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextAdministradores;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Administrador\OracleAdministradorRepository;
use Backoffice\Infrastructure\Security\NativePasswordHasher;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleConnection;
use Doctrine\Common\Annotations\AnnotationReader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Validator\Validation;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Integration/Application/UseCase/Security/AdministradorLoginUseCaseIntegrationTest.php --do-not-cache-result
class AdministradorLoginUseCaseIntegrationTest extends TestCase
{
    /** @var OracleConnection|null */
    private $connection;

    /** @var OracleAdministradorRepository|null */
    private $repository;

    /** @var PrextAdministradores|null */
    private $administradores;

    /** @var string[] */
    private $createdAdminEmails = [];

    protected function setUp(): void
    {
        $projectRoot = dirname(__DIR__, 6);
        $envFile = $projectRoot . '/tests/.env.test';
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

        $this->administradores = new PrextAdministradores();
        $this->administradores->setConnection($this->connection);
        $this->repository = new OracleAdministradorRepository($this->administradores);
    }

    protected function tearDown(): void
    {
        if ($this->connection === null) {
            return;
        }

        try {
            @oci_rollback($this->connection->getConnection());

            foreach (array_unique($this->createdAdminEmails) as $email) {
                $admin = $this->repository->findByEmail($email);
                if ($admin !== null) {
                    $this->repository->delete($admin);
                }
            }

            @oci_commit($this->connection->getConnection());
        } finally {
            $this->connection->close();
        }
    }

    public function testLoginValidatesNormalizesAndVerifiesCredentials(): void
    {
        $passwordHasher = new NativePasswordHasher();
        $admin = $this->createAdmin($passwordHasher, 'secret');
        $useCase = $this->useCase($this->repository, $passwordHasher);

        $result = $useCase->execute(new AdministradorLoginCommand('  ' . strtoupper($admin->getEmail()) . ' ', 'secret'));

        self::assertTrue($result->isSuccess());
        self::assertSame($admin->getId(), $result->getData()->getAdminId());
        self::assertSame($admin->getEmail(), $result->getData()->getEmail());
        self::assertTrue($result->getData()->isSuperUser());
        self::assertFalse($result->getData()->requiresPasswordChange());
    }

    public function testLoginRejectsInvalidPassword(): void
    {
        $passwordHasher = new NativePasswordHasher();
        $admin = $this->createAdmin($passwordHasher, 'secret');
        $useCase = $this->useCase($this->repository, $passwordHasher);

        $result = $useCase->execute(new AdministradorLoginCommand($admin->getEmail(), 'wrong-password'));

        self::assertFalse($result->isSuccess());
        self::assertSame('Email o clave invalidos', $result->getMessage());
    }

    public function testLoginRejectsMalformedEmailThroughSymfonyValidator(): void
    {
        $passwordHasher = new NativePasswordHasher();
        $useCase = $this->useCase($this->repository, $passwordHasher);

        $result = $useCase->execute(new AdministradorLoginCommand('not-an-email', 'secret'));

        self::assertFalse($result->isSuccess());
        self::assertSame('Formato de email no valido', $result->getMessage());
    }

    public function testLoginWithTemporaryPasswordRequiresPasswordChange(): void
    {
        $passwordHasher = new NativePasswordHasher();
        $admin = $this->createAdmin($passwordHasher, 'old-password');
        $admin->setTemporaryPassword($passwordHasher->hash('temporary-password'), new \DateTime('+1 day'));
        $this->repository->update($admin);
        $useCase = $this->useCase($this->repository, $passwordHasher);

        $result = $useCase->execute(new AdministradorLoginCommand($admin->getEmail(), 'temporary-password'));

        self::assertTrue($result->isSuccess());
        self::assertTrue($result->getData()->requiresPasswordChange());
    }

    private function createAdmin(NativePasswordHasher $passwordHasher, string $password): Administrador
    {
        $email = 'login-test-' . bin2hex(random_bytes(8)) . '@uimp.es';
        $this->createdAdminEmails[] = $email;

        $admin = new Administrador(
            '0',
            'Administrador login test',
            $email,
            $passwordHasher->hash($password),
            new \DateTime(),
            true,
            true
        );
        $this->repository->save($admin);

        $persistedAdmin = $this->repository->findByEmail($email);
        self::assertNotNull($persistedAdmin, 'The test administrator must be persisted in Oracle.');

        return $persistedAdmin;
    }

    private function useCase(OracleAdministradorRepository $repository, NativePasswordHasher $passwordHasher): AdministradorLoginUseCase
    {
        $validator = Validation::createValidatorBuilder()
            ->enableAnnotationMapping(true)
            ->setDoctrineAnnotationReader(new AnnotationReader())
            ->getValidator();

        return new AdministradorLoginUseCase($repository, $passwordHasher, $validator);
    }

    private function env(string $name): ?string
    {
        $value = getenv($name);

        return $value === false || $value === '' ? null : $value;
    }
}
