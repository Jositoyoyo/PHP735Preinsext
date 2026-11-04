<?php

namespace Backoffice\Application\ReadModel\Presupuesto;

final class PresupuestoPdfViewData
{
    
    /** @var string */
    private $numero;
    /** @var string */
    private $version;
    /** @var string */
    private $idioma;
    /** @var \DateTimeInterface */
    private $fechaEmision;
    /** @var string */
    private $anyoAcademico;
    /** @var string */
    private $destinatarioNombre;
    /** @var array */
    private $destinatarioDireccion;
    /** @var ?string */
    private $cursoCodigo;
    /** @var ?string */
    private $cursoNombre;
    /** @var string|null */
    private $tipoCursoNombre;
    /** @var array */
    private $secciones;
    /** @var string */  
    private $total;
    /** @var string */
    private $moneda;

    public function __construct(
        string $numero,
        string $version,
        string $idioma,
        \DateTimeInterface $fechaEmision,
        string $anyoAcademico,
        string $destinatarioNombre,
        array $destinatarioDireccion,
        ?string $cursoCodigo,
        ?string $cursoNombre,
        ?string $tipoCursoNombre,
        array $secciones,
        string $total,
        string $moneda
    ) {
        $this->numero = $numero;
        $this->version = $version;
        $this->idioma = $idioma;
        $this->fechaEmision = $fechaEmision;
        $this->anyoAcademico = $anyoAcademico;
        $this->destinatarioNombre = $destinatarioNombre;
        $this->destinatarioDireccion = $destinatarioDireccion;
        $this->cursoCodigo = $cursoCodigo;
        $this->cursoNombre = $cursoNombre;
        $this->tipoCursoNombre = $tipoCursoNombre;
        $this->secciones = $secciones;
        $this->total = $total;
        $this->moneda = $moneda;
    }

    public function getNumero(): string { return $this->numero; }
    public function getVersion(): string { return $this->version; }
    public function getIdioma(): string { return $this->idioma; }
    public function getFechaEmision(): \DateTimeInterface { return $this->fechaEmision; }
    public function getAnyoAcademico(): string { return $this->anyoAcademico; }
    public function getDestinatarioNombre(): string { return $this->destinatarioNombre; }
    public function getDestinatarioDireccion(): array { return $this->destinatarioDireccion; }
    public function getCursoCodigo(): ?string { return $this->cursoCodigo; }
    public function getCursoNombre(): ?string { return $this->cursoNombre; }
    public function getTipoCursoNombre(): ?string { return $this->tipoCursoNombre; }
    public function getSecciones(): array { return $this->secciones; }
    public function getTotal(): string { return $this->total; }
    public function getMoneda(): string { return $this->moneda; }
}
