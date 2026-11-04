<?php

namespace Backoffice\Application\UseCase\Administrador\Create;

use Backoffice\Domain\Entity\Administrador\Administrador;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class CreateAdministradorCommand
{
    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.users.messages.nombre_required")
     */
    public $nombre;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.users.messages.email_invalid")
     * @Assert\Email(message="backoffice.users.messages.email_invalid")
     */
    public $email;

    /** @var bool */
    public $isSuperUser = false;

    /** @var bool */
    public $isActive = true;

    public function __construct(?string $nombre, ?string $email, bool $isSuperUser = false, bool $isActive = true)
    {
        $this->nombre = $nombre;
        $this->email = $email;
        $this->isSuperUser = $isSuperUser;
        $this->isActive = $isActive;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['nombre']) ? (string) $data['nombre'] : null,
            isset($data['email']) ? (string) $data['email'] : null,
            !empty($data['is_superuser']),
            isset($data['is_active']) ? (bool) $data['is_active'] : true
        );
    }

    public function normalize(): void
    {
        $this->nombre = trim((string) $this->nombre);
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
