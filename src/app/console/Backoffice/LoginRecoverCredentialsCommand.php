<?php

namespace Console\Backoffice;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Base\Shared\Console\Command\BaseCommand;
use Base\Shared\Contract\Email\MailerInterface;

class LoginRecoverCredentialsCommand extends BaseCommand
{
    
    /** @var string */
    protected static $defaultName = 'backoffice:login-recover-credentials';

    /** @var AdministradorRepositoryInterface */
    private $adminUsersRepository;
    /** @var MailerInterface */
    private $mailerService;
    /** @var PasswordGeneratorInterface */
    private $passwordGenerator;
    /** @var PasswordHasherInterface */
    private $passwordHasher;

    public function __construct(
        AdministradorRepositoryInterface $adminUsersRepository,
        MailerInterface $mailerService,
        PasswordGeneratorInterface $passwordGenerator,
        PasswordHasherInterface $passwordHasher
    )
    {
        parent::__construct();
        $this->adminUsersRepository = $adminUsersRepository;
        $this->mailerService = $mailerService;
        $this->passwordGenerator = $passwordGenerator;
        $this->passwordHasher = $passwordHasher;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Resetea y envia por email la contrasena temporal de un administrador.')
            ->addOption('email', null, InputOption::VALUE_REQUIRED, 'Email del administrador');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {

        $email = $input->getOption('email');

        if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $output->writeln('<error>El parametro --email es obligatorio y debe ser un email valido.</error>');
            return Command::INVALID;
        }

        if (!$administrador = $this->adminUsersRepository->findByEmail($email))
        {
            $output->writeln('<info>Usuario no encontrado</info>');
            return Command::INVALID;
        }

        if (!$administrador->isActive()) 
        {
            $output->writeln('<info>Usuario desactivado</info>');
            return Command::INVALID;
        }

        $plainPassword = $this->passwordGenerator->generate(16);
        $hashPassword  = $this->passwordHasher->hash($plainPassword);

        $administrador->setTemporaryPassword($hashPassword, new \DateTime('+24 hours'));
        $this->adminUsersRepository->update($administrador);
        
        $this->mailerService->sendHtml(
            $administrador->getEmail(),
            'Credenciales de acceso al Backoffice',
            $this->renderHtml('emails/backoffice/recuperar_password.html.twig', [
                'administrador' => $administrador,
                'passwordTemporal' => $plainPassword,
            ])
        );

        $output->writeln('<info>Correo enviado</info>');
        return Command::SUCCESS;

    }
}
