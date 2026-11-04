<?php

namespace Preinsext\Domain\Entity;

class Documentacion
{
    /** @var string|null */
    private $falta;
    /** @var string|null */
    private $sol_codnum;
    /** @var string|null */
    private $doc_codnum;
    /** @var string|null */
    private $file_name;
    /** @var string|null */
    private $file_type;
     /** @var string|null */
    private $final_name;
     /** @var string|null */
    private $upload_dir;
     /** @var string|null */
    private $full_path;
     /** @var string|null */
    private $codalf;
     /** @var string|null */
    private $allowed_types;
     /** @var string|null */
    private $cfg_file_maxsize;
     /** @var string|null */
    private $tipo;
     /** @var string|null */
    private $descripcion;
     /** @var string|null */
    private $flgobliga;
     /** @var string|null */
    private $flgactivo;
     /** @var string|null */
    private $flgvisible;
     /** @var string|null */
    private $orden;

    private function __construct() {}

    public static function create(
        ?string $falta,
        ?string $sol_codnum,
        ?string $doc_codnum,
        ?string $file_name,
        ?string $file_type,
        ?string $final_name,
        ?string $upload_dir,
        ?string $full_path,
        ?string $codalf,
        ?string $allowed_types,
        ?string $cfg_file_maxsize,
        ?string $tipo,
        ?string $descripcion,
        ?string $flgobliga,
        ?string $flgactivo,
        ?string $flgvisible,
        ?string $orden
    ) : self
        {
            $self = new self();
            $self->falta = $falta;
            $self->sol_codnum = $sol_codnum;
            $self->doc_codnum = $doc_codnum;
            $self->file_name = $file_name;
            $self->file_type = $file_type;
            $self->final_name = $final_name;
            $self->upload_dir = $upload_dir;
            $self->full_path = $full_path;
            $self->codalf = $codalf;
            $self->allowed_types = $allowed_types;
            $self->cfg_file_maxsize = $cfg_file_maxsize;
            $self->tipo = $tipo;
            $self->descripcion = $descripcion;
            $self->flgobliga = $flgobliga;
            $self->flgactivo = $flgactivo;
            $self->flgvisible = $flgvisible;
            $self->orden = $orden;
            return $self;
        }

     public static function nuevo(
        ?string $sol_codnum,
        ?string $doc_codnum,
        ?string $file_name,
        ?string $file_type,
        ?string $final_name,
        ?string $upload_dir,
        ?string $full_path
     ) : self
        {
            $self = new self();
            $self->sol_codnum = $sol_codnum;
            $self->doc_codnum = $doc_codnum;
            $self->file_name = $file_name;
            $self->file_type = $file_type;
            $self->final_name = $final_name;
            $self->upload_dir = $upload_dir;
            $self->full_path = $full_path;
            return $self;
        }

    public function isUploaded(): bool
    {
        return !empty($this->file_name) && !empty($this->full_path);
    }

    public function getFalta(): ?string { return $this->falta; } 
    public function getSolCodnum(): ?string { return $this->sol_codnum; }
    public function getDocCodnum(): ?string { return $this->doc_codnum; }
    public function getFileName(): ?string { return $this->file_name; }
    public function getFileType(): ?string { return $this->file_type; }
    public function getFinalName(): ?string { return $this->final_name; }
    public function getUploadDir(): ?string { return $this->upload_dir; }
    public function getFullPath(): ?string { return $this->full_path; }
    public function getTipo(): ?string { return $this->tipo; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getCodalf(): ?string { return $this->codalf; }
    public function getAllowedTypes(): ?string { return $this->allowed_types; }
    public function getCfgFileMaxsize(): ?string { return $this->cfg_file_maxsize; }
    public function getFlgObliga(): ?string { return $this->flgobliga; }
    public function getFlgActivo(): ?string { return $this->flgactivo; }
    public function getFlgVisible(): ?string { return $this->flgvisible; }
    public function getOrden(): ?string { return $this->orden; }

}