<?php

namespace Backoffice\Application\UseCase\Administrador\Open;

class OpenAdministradorCommand
{
    /** @var int */
    private $id;

    public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function getId(): string
    {
        return $this->id;
    }
}
