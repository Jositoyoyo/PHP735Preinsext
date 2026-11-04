<?php

namespace Backoffice\Domain\Entity\Presupuesto;

class PresupuestoPdf
{
    /** @var string|null */
    private $id;
    /** @var string|null */
    private $presupuestoId;
    /** @var string|null */
    private $version;
    /** @var string */
    private $filename;
    /** @var string */
    private $path;
    /** @var string */
    private $mimeType;
    /** @var int */
    private $size;
    /** @var string */
    private $sha256;
    /** @var \DateTimeInterface|null */
    private $fechaCreacion;

    private function __construct(
        ?string $id,
        ?string $presupuestoId,
        ?string $version,
        string $filename,
        string $path,
        string $mimeType,
        int $size,
        string $sha256,
        ?\DateTimeInterface $fechaCreacion
    ) {
        $this->id = $id;
        $this->presupuestoId = $presupuestoId;
        $this->version = $version;
        $this->filename = $filename;
        $this->path = $path;
        $this->mimeType = $mimeType;
        $this->size = $size;
        $this->sha256 = $sha256;
        $this->fechaCreacion = $fechaCreacion;
    }

    public static function create(
        string $filename,
        string $path,
        string $mimeType,
        int $size,
        string $sha256
    ): self {
        return new self(
            null,
            null,
            null,
            $filename,
            $path,
            $mimeType,
            $size,
            $sha256,
            null
        );
    }

    public static function reconstitute(
        string $id,
        string $presupuestoId,
        string $version,
        string $filename,
        string $path,
        string $mimeType,
        int $size,
        string $sha256,
        \DateTimeInterface $fechaCreacion
    ): self {
        return new self(
            $id,
            $presupuestoId,
            $version,
            $filename,
            $path,
            $mimeType,
            $size,
            $sha256,
            $fechaCreacion
        );
    }

    public function getId(): string
    {
        return $this->requiredPersistedValue($this->id);
    }

    public function getPresupuestoId(): string
    {
        return $this->requiredPersistedValue($this->presupuestoId);
    }

    public function getVersion(): string
    {
        return $this->requiredPersistedValue($this->version);
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function getSha256(): string
    {
        return $this->sha256;
    }

    public function getFechaCreacion(): \DateTimeInterface
    {
        if ($this->fechaCreacion === null) {
            throw new \LogicException('The presupuesto PDF has not been persisted yet.');
        }

        return $this->fechaCreacion;
    }

    private function requiredPersistedValue(?string $value): string
    {
        if ($value === null) {
            throw new \LogicException('The presupuesto PDF has not been persisted yet.');
        }

        return $value;
    }
}
