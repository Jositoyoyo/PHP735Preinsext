<?php

namespace Backoffice\Application\UseCase\Security\RecoverCredentials;

use Backoffice\Domain\Entity\Administrador\Administrador;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class AdministradorRecoverCredentialsCommand
{
    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.login.recover.messages.email_invalid")
     * @Assert\Email(message="backoffice.login.recover.messages.email_invalid")
     */
    public $email;

    public function __construct(?string $email)
    {
        $this->email = $email;
    }

    public function normalize(): void
    {
        $this->email = strtolower(trim((string) $this->email));
    }

    /**
     * @Assert\Callback
     */
    public function validateAllowedEmailDomain(ExecutionContextInterface $context): void
    {
        if ($this->email === null || $this->email === '' || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        if (!Administrador::isAllowedEmailDomain($this->email)) {
            $context->buildViolation('backoffice.users.messages.email_not_allowed')
                ->atPath('email')
                ->addViolation();
        }
    }
}
