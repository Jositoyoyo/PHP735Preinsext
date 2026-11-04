<?php

namespace Backoffice\Application\UseCase\Security\ChangePassword;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class AdministradorChangePasswordCommand
{
    /**
     * @var int
     *
     * @Assert\Positive(message="backoffice.password_change.messages.session_invalid")
     */
    public $adminId;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.password_change.messages.password_required")
     */
    public $password;

    /** @var string|null */
    public $confirmPassword;

    public function __construct(string $adminId, ?string $password, ?string $confirmPassword)
    {
        $this->adminId = $adminId;
        $this->password = $password;
        $this->confirmPassword = $confirmPassword;
    }

    public function normalize(): void
    {
        $this->password = trim((string) $this->password);
        $this->confirmPassword = trim((string) $this->confirmPassword);
    }

    /**
     * @Assert\Callback
     */
    public function validatePasswordConfirmation(ExecutionContextInterface $context): void
    {
        if ($this->password === null || $this->password === '') {
            return;
        }

        if (strlen($this->password) < 8) {
            $context->buildViolation('backoffice.password_change.messages.password_too_short')
                ->atPath('password')
                ->addViolation();
        }

        if ($this->password !== (string) $this->confirmPassword) {
            $context->buildViolation('backoffice.password_change.messages.password_mismatch')
                ->atPath('confirmPassword')
                ->addViolation();
        }
    }
}
