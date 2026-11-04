<?php

namespace Backoffice\Application\ReadModel\Administrador;

class AdministradorListItemReadModel
{
    /** @var string */
    private $id;
    /** @var string */
    private $nombre;
    /** @var string */
    private $email;
    /** @var \DateTimeInterface|null */
    private $createdAt;
    /** @var bool */
    private $superUser;
    /** @var bool */
    private $active;

    public function __construct(
        string $id,
        string $nombre,
        string $email,
        ?\DateTimeInterface $createdAt,
        bool $superUser,
        bool $active
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->createdAt = $createdAt;
        $this->superUser = $superUser;
        $this->active = $active;
    }

    public function getId(): string { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getEmail(): string { return $this->email; }
    public function getCreatedAt(): ?\DateTimeInterface { return $this->createdAt; }
    public function isSuperUser(): bool { return $this->superUser; }
    public function isActive(): bool { return $this->active; }
}
