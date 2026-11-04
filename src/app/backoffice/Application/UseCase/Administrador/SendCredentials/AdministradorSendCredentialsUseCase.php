<?php

namespace Backoffice\Application\UseCase\Administrador\SendCredentials;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Base\Shared\Contract\Email\MailerInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;

class AdministradorSendCredentialsUseCase
{
    /** @var AdministradorRepositoryInterface */
    private $adminUsers;

    /** @var MailerInterface */
    private $mailerService;

    /** @var PasswordGeneratorInterface */
    private $passwordGenerator;

    /** @var PasswordHasherInterface */
    private $passwordHasher;

    public function __construct(
        AdministradorRepositoryInterface $adminUsers,
        MailerInterface $mailerService,
        PasswordGeneratorInterface $passwordGenerator,
        PasswordHasherInterface $passwordHasher
    ) {
        $this->adminUsers = $adminUsers;
        $this->mailerService = $mailerService;
        $this->passwordGenerator = $passwordGenerator;
        $this->passwordHasher = $passwordHasher;
    }

    public function execute(string $id): Result
    {

        if (!$admin = $this->adminUsers->findById($id)) 
        {
            return Result::badRequest('backoffice.users.messages.not_found');
        }

        $plainPassword = $this->passwordGenerator->generate(16);
        $password      = $this->passwordHasher->hash($plainPassword);

        $admin->setTemporaryPassword($password, new \DateTime('+24 hours'));
        $this->adminUsers->update($admin);

        if (!$this->sendEmail($admin->getEmail(), $admin->getNombre(), $plainPassword)) 
        {
            return Result::badRequest('backoffice.users.messages.email_send_failed');
        }

        return Result::ok($admin);
        
    }

    private function sendEmail(string $email, string $nombre, string $password): bool
    {
        $subject = 'Credenciales de acceso al Backoffice';
        $body = sprintf(
            "Hola %s,\n\nSe han generado nuevas credenciales de acceso para el Backoffice.\n\nEmail: %s\nContraseña temporal: %s\n\nAl iniciar sesión deberás escribir una contraseña definitiva.\n\nSaludos.\n",
            $nombre,
            $email,
            $password
        );

         return $this->mailerService->sendText($email, $subject, $body);
    }
}
