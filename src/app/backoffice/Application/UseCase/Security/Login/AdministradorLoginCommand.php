<?php

namespace Backoffice\Application\UseCase\Security\Login;

use Symfony\Component\Validator\Constraints as Assert;

class AdministradorLoginCommand
{
    /**
     * @var string
     *
     * @Assert\NotBlank(message="Email y clave son requeridos")
     * @Assert\Email(message="Formato de email no valido")
     */
    private $email;

    /**
     * @var string
     *
     * @Assert\NotBlank(message="Email y clave son requeridos")
     */
    private $password;

    public function __construct(string $email, string $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    public function normalize(): void
    {
        $this->email = strtolower(trim($this->email));
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }
}
