<?php

namespace Console\Backoffice;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Console\Command\BaseCommand;
use Base\Shared\Contract\Email\MailerInterface;

class UserSendCredentialsCommand extends BaseCommand
{
    /** @var string */
    protected static $defaultName = 'backoffice:user-send-credentials';

    /** @var AdministradorRepositoryInterface */
    private $administrators;
    /** @var MailerInterface */
    private $mailer;
    /** @var PasswordGeneratorInterface */
    private $passwordGenerator;
    /** @var PasswordHasherInterface */
    private $passwordHasher;

    public function __construct(
        AdministradorRepositoryInterface $administrators,
        MailerInterface $mailer,
        PasswordGeneratorInterface $passwordGenerator,
        PasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
        $this->administrators = $administrators;
        $this->mailer = $mailer;
        $this->passwordGenerator = $passwordGenerator;
        $this->passwordHasher = $passwordHasher;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Genera y envia credenciales temporales a un administrador.')
            ->addOption('codnum', null, InputOption::VALUE_REQUIRED, 'Identificador del administrador');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $codnum = $input->getOption('codnum');
        if (!is_string($codnum) || !ctype_digit($codnum) || (int) $codnum <= 0) {
            $output->writeln('<error>El parametro --codnum es obligatorio y debe ser un entero positivo.</error>');
            return Command::INVALID;
        }

        $administrador = $this->administrators->findById($codnum);
        if ($administrador === null) {
            $output->writeln('<info>Usuario no encontrado</info>');
            return Command::INVALID;
        }

        if (!$administrador->isActive()) {
            $output->writeln('<info>Usuario desactivado</info>');
            return Command::INVALID;
        }

        $plainPassword = $this->passwordGenerator->generate(16);
        $hash = $this->passwordHasher->hash($plainPassword);
        $administrador->setTemporaryPassword($hash, new \DateTime('+24 hours'));
        $this->administrators->update($administrador);

        $sent = $this->mailer->sendHtml(
            $administrador->getEmail(),
            'Credenciales de acceso al Backoffice',
            $this->renderHtml('emails/backoffice/recuperar_password.html.twig', [
                'administrador' => $administrador,
                'passwordTemporal' => $plainPassword,
            ])
        );

        if (!$sent) {
            $output->writeln('<error>No se ha podido enviar el correo de credenciales.</error>');
            return Command::FAILURE;
        }

        $output->writeln('<info>Credenciales de acceso enviadas</info>');

        return Command::SUCCESS;
    }
}
