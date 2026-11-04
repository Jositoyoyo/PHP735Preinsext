<?php

namespace Backoffice\Application\ReadModel\Tasa;

class SearchTasaFromUxxiItemReadModel
{
    public const STATUS_NEW = 'NEW';
    public const STATUS_CHANGED = 'CHANGED';
    public const STATUS_UNCHANGED = 'UNCHANGED';
    public const STATUS_AMBIGUOUS = 'AMBIGUOUS';
    public const STATUS_INVALID = 'INVALID';
    public const STATUS_INCONSISTENT = 'INCONSISTENT';

    /** @var UxxiTasaRowReadModel */
    private $row;
    /** @var string */
    private $status;
    /** @var string|null */
    private $message;

    public function __construct(UxxiTasaRowReadModel $row, string $status, ?string $message = null)
    {
        $this->row = $row;
        $this->status = $status;
        $this->message = $message;
    }

    public function getSelectionId(): string { return $this->row->getSelectionId(); }
    public function getUxxiId(): string { return $this->row->getUxxiId(); }
    public function getCursoCodigo(): string { return $this->row->getCursoCodigo(); }
    public function getAnyoAcademico(): string { return $this->row->getAnyoAcademico(); }
    public function getDescripcion(): string { return $this->row->getDescripcion(); }
    public function getDescripcionIngles(): ?string { return $this->row->getDescripcionIngles(); }
    public function getImporte(): string { return $this->row->getImporte(); }
    public function getStatus(): string { return $this->status; }
    public function getMessage(): ?string { return $this->message; }

    public function isSelectable(): bool
    {
        return in_array($this->status, [self::STATUS_NEW, self::STATUS_CHANGED], true);
    }
}
