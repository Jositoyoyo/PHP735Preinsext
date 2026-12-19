<?php

namespace Tests\Console\Integration\Support;

use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Console\Command\BaseCommand;
use Base\Shared\Contract\Email\MailerInterface;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\ApplicationTester;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Symfony\Component\Translation\Translator;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

abstract class ConsoleCommandIntegrationTestCase extends \PHPUnit\Framework\TestCase
{
    protected function runConsoleCommand(BaseCommand $command, array $arguments): ApplicationTester
    {
        $this->configureCommandPresentation($command);
        $application = new Application();
        $application->setAutoExit(false);
        $application->add($command);

        $tester = new ApplicationTester($application);
        $tester->run(array_merge(['command' => $command->getName()], $arguments), ['decorated' => false]);

        return $tester;
    }

    protected function configureCommandPresentation(BaseCommand $command): void
    {
        $root = dirname(__DIR__, 5);
        $twig = new Environment(new FilesystemLoader([
            $root . '/app/console/Presentation/Views',
        ]), ['cache' => false, 'autoescape' => 'html']);
        $twig->addExtension(new TranslationExtension($this->translator()));
        $twig->addGlobal('app_public_url', 'https://example.test');
        $command->setTwig($twig);
        $command->setTranslator($this->translator());
    }

    protected function translator(): Translator
    {
        $root = dirname(__DIR__, 5);
        $translator = new Translator('es');
        $translator->addLoader('yaml', new YamlFileLoader());
        $translator->addResource('yaml', $root . '/app/console/Presentation/Translations/messages.es.yaml', 'es', 'messages');
        $translator->addResource('yaml', $root . '/app/console/Presentation/Translations/messages.en.yaml', 'en', 'messages');

        return $translator;
    }

    protected function recordingMailer(): MailerInterface
    {
        return new class implements MailerInterface {
            /** @var array */
            public $messages = [];

            public function sendHtml($to, string $subject, string $htmlBody): bool
            {
                $this->messages[] = ['to' => $to, 'subject' => $subject, 'html' => $htmlBody];
                return true;
            }

            public function sendText($to, string $subject, string $textBody): bool
            {
                return true;
            }
        };
    }

    protected function solicitudRepository(Solicitud $solicitud, string $codnum): SolicitudRepositoryInterface
    {
        return new class($solicitud, $codnum) implements SolicitudRepositoryInterface {
            /** @var Solicitud */
            private $solicitud;
            /** @var string */
            private $codnum;

            public function __construct(Solicitud $solicitud, string $codnum)
            {
                $this->solicitud = $solicitud;
                $this->codnum = $codnum;
            }

            public function findByTipoDocNumdoc(string $tipodoc, string $numdoc): array { return []; }
            public function findOneUltimaNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud { return null; }
            public function findOneByCodnum(string $codnum): ?Solicitud { return $codnum === $this->codnum ? $this->solicitud : null; }
            public function findOneBorradorByCodnum(string $codnum): ?Solicitud { return null; }
            public function findOneBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud { return null; }
            public function findNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array { return []; }
            public function findByTipoDocNumIdEstado(string $tipodoc, string $numdoc, string $id_estado): array { return []; }
            public function findBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array { return []; }
            public function nuevaSolicitud(Solicitud $solicitud): string { return ''; }
            public function actualizarSolicitud(Solicitud $solicitud): void {}
            public function borrarSolicitud(string $codnum): void {}
            public function registrarSolicitud(Solicitud $solicitud): void {}
        };
    }

    protected function administradorRepository(Administrador $administrador, string $id): AdministradorRepositoryInterface
    {
        return new class($administrador, $id) implements AdministradorRepositoryInterface {
            /** @var Administrador */
            private $administrador;
            /** @var string */
            private $id;
            /** @var array */
            public $updated = [];

            public function __construct(Administrador $administrador, string $id)
            {
                $this->administrador = $administrador;
                $this->id = $id;
            }

            public function findByEmail(string $email): ?Administrador
            {
                return $email === $this->administrador->getEmail() ? $this->administrador : null;
            }

            public function findById(string $id): ?Administrador
            {
                return $id === $this->id ? $this->administrador : null;
            }

            public function save(Administrador $administrador): void {}

            public function update(Administrador $administrador): void
            {
                $this->updated[] = $administrador;
            }

            public function delete(Administrador $administrador): void {}
        };
    }
}
