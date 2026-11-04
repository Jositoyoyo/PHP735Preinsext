<?php

namespace Backoffice\Application\UseCase\Administrador\UpdateProfile;

use Symfony\Component\Validator\Constraints as Assert;

class AdministradorUpdateProfileNameCommand
{
    /**
     * @var int
     *
     * @Assert\Positive(message="backoffice.profile.messages.not_found")
     */
    public $adminId;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.profile.messages.nombre_required")
     */
    public $nombre;

    public function __construct(string $adminId, ?string $nombre)
    {
        $this->adminId = $adminId;
        $this->nombre = $nombre;
    }

    public function normalize(): void
    {
        $this->nombre = trim((string) $this->nombre);
    }
}
