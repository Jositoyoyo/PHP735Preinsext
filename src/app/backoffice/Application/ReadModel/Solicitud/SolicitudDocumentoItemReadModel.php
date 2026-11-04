<?php

namespace Backoffice\Application\ReadModel\Solicitud;

class SolicitudDocumentoItemReadModel
{
    /** @var \DateTimeInterface|null */
    private $fechaAlta;

    /** @var string|null */
    private $solCodnum;

    /** @var string|null */
    private $fileName;

    /** @var string|null */
    private $fileType;

    /** @var string|null */
    private $finalName;

    /** @var string|null */
    private $uploadDir;

    /** @var string|null */
    private $fullPath;

    /** @var string|null */
    private $docCodnum;

    /** @var string|null */
    private $codalf;

    /** @var string|null */
    private $allowedTypes;

    /** @var string|null */
    private $cfgFileMaxsize;

    /** @var string|null */
    private $tipoes;

    /** @var string|null */
    private $tipoen;

    /** @var string|null */
    private $desces;

    /** @var string|null */
    private $descen;

    /** @var string|null */
    private $flgObliga;

    /** @var string|null */
    private $flgActivo;

    /** @var string|null */
    private $flgVisible;

    /** @var string|null */
    private $orden;

    public function __construct(
        ?\DateTimeInterface $fechaAlta,
        ?string $solCodnum,
        ?string $fileName,
        ?string $fileType,
        ?string $finalName,
        ?string $uploadDir,
        ?string $fullPath,
        ?string $docCodnum,
        ?string $codalf,
        ?string $allowedTypes,
        ?string $cfgFileMaxsize,
        ?string $tipoes,
        ?string $tipoen,
        ?string $desces,
        ?string $descen,
        ?string $flgObliga,
        ?string $flgActivo,
        ?string $flgVisible,
        ?string $orden
    ) {
        $this->fechaAlta = $fechaAlta;
        $this->solCodnum = $solCodnum;
        $this->fileName = $fileName;
        $this->fileType = $fileType;
        $this->finalName = $finalName;
        $this->uploadDir = $uploadDir;
        $this->fullPath = $fullPath;
        $this->docCodnum = $docCodnum;
        $this->codalf = $codalf;
        $this->allowedTypes = $allowedTypes;
        $this->cfgFileMaxsize = $cfgFileMaxsize;
        $this->tipoes = $tipoes;
        $this->tipoen = $tipoen;
        $this->desces = $desces;
        $this->descen = $descen;
        $this->flgObliga = $flgObliga;
        $this->flgActivo = $flgActivo;
        $this->flgVisible = $flgVisible;
        $this->orden = $orden;
    }

    public function getFechaAlta(): ?\DateTimeInterface { return $this->fechaAlta; }
    public function getFalta(): ?\DateTimeInterface { return $this->fechaAlta; }
    public function getSolCodnum(): ?string { return $this->solCodnum; }
    public function getFileName(): ?string { return $this->fileName; }
    public function getFileType(): ?string { return $this->fileType; }
    public function getFinalName(): ?string { return $this->finalName; }
    public function getUploadDir(): ?string { return $this->uploadDir; }
    public function getFullPath(): ?string { return $this->fullPath; }
    public function getDocCodnum(): ?string { return $this->docCodnum; }
    public function getCodalf(): ?string { return $this->codalf; }
    public function getAllowedTypes(): ?string { return $this->allowedTypes; }
    public function getCfgFileMaxsize(): ?string { return $this->cfgFileMaxsize; }
    public function getTipoes(): ?string { return $this->tipoes; }
    public function getTipoen(): ?string { return $this->tipoen; }
    public function getDesces(): ?string { return $this->desces; }
    public function getDescen(): ?string { return $this->descen; }
    public function getFlgObliga(): ?string { return $this->flgObliga; }
    public function getFlgActivo(): ?string { return $this->flgActivo; }
    public function getFlgVisible(): ?string { return $this->flgVisible; }
    public function getOrden(): ?string { return $this->orden; }

    public function getTipo(): ?string { return $this->tipoes ?: $this->tipoen; }
    public function getDescripcion(): ?string { return $this->desces ?: $this->descen; }

    public function isUploaded(): bool
    {
        return $this->fileName !== null || $this->finalName !== null || $this->fullPath !== null;
    }

    public function isRequired(): bool
    {
        return $this->flgObliga === 'S';
    }
}
