<?php

namespace Backoffice\Domain\Entity\Administrador;

class Administrador
{
    private const ALLOWED_EMAIL_DOMAIN_PATTERN = '/@([^.]+\.)*uimp\.es$/i';

    /** @var string */
    private $id;

    /** @var string */
    private $nombre;

    /** @var string */
    private $email;

    /** @var string */
    private $passwordHash;

    /** @var \DateTime */
    private $createdAt;

    /** @var bool */
    private $isSuperUser;

    /** @var bool */
    private $isActive;

    /** @var string|null */
    private $temporaryPasswordHash;

    /** @var \DateTime|null */
    private $temporaryPasswordExpiresAt;

    /** @var bool */
    private $mustChangePassword;

    /** @var \DateTime|null */
    private $passwordUpdatedAt;

    public function __construct(
        string $id,
        string $nombre,
        string $email,
        string $passwordHash,
        \DateTime $createdAt,
        bool $isSuperUser = false,
        bool $isActive = true,
        ?string $temporaryPasswordHash = null,
        ?\DateTime $temporaryPasswordExpiresAt = null,
        bool $mustChangePassword = false,
        ?\DateTime $passwordUpdatedAt = null
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->createdAt = $createdAt;
        $this->isSuperUser = $isSuperUser;
        $this->isActive = $isActive;
        $this->temporaryPasswordHash = $temporaryPasswordHash;
        $this->temporaryPasswordExpiresAt = $temporaryPasswordExpiresAt;
        $this->mustChangePassword = $mustChangePassword;
        $this->passwordUpdatedAt = $passwordUpdatedAt;
    }

    public static function create(
        string $nombre,
        string $email,
        string $passwordHash,
        bool $isSuperUser,
        bool $isActive
    ): self {
        return new self(
            0,
            $nombre,
            $email,
            $passwordHash,
            new \DateTime(),
            $isSuperUser,
            $isActive
        );
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function isSuperUser(): bool
    {
        return $this->isSuperUser;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getTemporaryPasswordHash(): ?string
    {
        return $this->temporaryPasswordHash;
    }

    public function getTemporaryPasswordExpiresAt(): ?\DateTime
    {
        return $this->temporaryPasswordExpiresAt;
    }

    public function mustChangePassword(): bool
    {
        return $this->mustChangePassword;
    }

    public function getPasswordUpdatedAt(): ?\DateTime
    {
        return $this->passwordUpdatedAt;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public static function isAllowedEmailDomain(string $email): bool
    {
        return preg_match(self::ALLOWED_EMAIL_DOMAIN_PATTERN, $email) === 1;
    }

    public function setPasswordHash(string $passwordHash): void
    {
        $this->passwordHash = $passwordHash;
    }

    public function setSuperUser(bool $isSuperUser): void
    {
        $this->isSuperUser = $isSuperUser;
    }

    public function setActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function setTemporaryPassword(string $temporaryPasswordHash, \DateTime $expiresAt): void
    {
        $this->temporaryPasswordHash = $temporaryPasswordHash;
        $this->temporaryPasswordExpiresAt = $expiresAt;
        $this->mustChangePassword = true;
    }

    public function isTemporaryPasswordExpired(\DateTime $now): bool
    {
        if ($this->temporaryPasswordExpiresAt === null) {
            return true;
        }

        return $this->temporaryPasswordExpiresAt < $now;
    }

    public function completePasswordChange(string $passwordHash, \DateTime $updatedAt): void
    {
        $this->passwordHash = $passwordHash;
        $this->temporaryPasswordHash = null;
        $this->temporaryPasswordExpiresAt = null;
        $this->mustChangePassword = false;
        $this->passwordUpdatedAt = $updatedAt;
    }
}
