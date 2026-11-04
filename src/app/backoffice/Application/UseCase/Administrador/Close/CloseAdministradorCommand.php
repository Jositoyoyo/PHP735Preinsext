<?php

namespace Backoffice\Application\UseCase\Administrador\Close;

class CloseAdministradorCommand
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
