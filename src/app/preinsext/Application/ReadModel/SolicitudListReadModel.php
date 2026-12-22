<?php

namespace Preinsext\Application\ReadModel;

class SolicitudListReadModel
{
    /** @var int */
    private $codnum;

    /** @var \DateTimeInterface|null */
    private $fechaAlta;

    /** @var \DateTimeInterface|null */
    private $fechaModificacion;

    /** @var string|null */
    private $referencia;

    /** @var string|null */
    private $tipoDocumentoCodigo;

    /** @var string|null */
    private $numeroDocumento;

    /** @var string|null */
    private $documento;

    /** @var string|null */
    private $nombre;

    /** @var string|null */
    private $apellidos;

    /** @var string|null */
    private $nombreCompleto;

    /** @var string|null */
    private $email;

    /** @var string|null */
    private $anyoAcademico;

    /** @var string|null */
    private $preTelefono;

    /** @var string|null */
    private $telefono;

    /** @var string|null */
    private $preMovil;

    /** @var string|null */
    private $movil;

    /** @var string|null */
    private $estadoPreferenciaId;

    /** @var string|null */
    private $preferenciasObservaciones;

    /** @var string|null */
    private $preferenciasMotivosDenegacion;

    /** @var string|null */
    private $cursoCodnum;

    /** @var string|null */
    private $cursoCodalf;

    /** @var string|null */
    private $cursoNombreEs;

    /** @var string|null */
    private $cursoNombreEn;

    /** @var string|null */
    private $cursoNombre;

    /** @var string|null */
    private $cursoCentro;

    /** @var \DateTimeInterface|null */
    private $fechaInicioCurso;

    /** @var \DateTimeInterface|null */
    private $fechaFinCurso;

    /** @var int|null */
    private $numeroHoras;

    /** @var int|null */
    private $numeroSemanas;

    /** @var int|null */
    private $mes;

    /** @var int|null */
    private $anio;

    /** @var string|null */
    private $tipoCursoCodnum;

    /** @var string|null */
    private $tipoCursoCodalf;

    /** @var string|null */
    private $tipoCursoNombreEs;

    /** @var string|null */
    private $tipoCursoNombreEn;

    /** @var string|null */
    private $tipoCursoNombre;

    /** @var string|null */
    private $estadoNombreEs;

    /** @var string|null */
    private $estadoNombreEn;

    /** @var string|null */
    private $estadoPreferencia;

    /** @var string|null */
    private $otraFechaInicio;

    /** @var string|null */
    private $otraFechaFin;

    public function __construct(
        int $codnum,
        ?\DateTimeInterface $fechaAlta,
        ?\DateTimeInterface $fechaModificacion,
        ?string $referencia,
        ?string $tipoDocumentoCodigo,
        ?string $numeroDocumento,
        ?string $nombre,
        ?string $apellidos,
        ?string $email,
        ?string $anyoAcademico,
        ?string $preTelefono,
        ?string $telefono,
        ?string $preMovil,
        ?string $movil,
        ?string $estadoPreferenciaId,
        ?string $preferenciasObservaciones,
        ?string $preferenciasMotivosDenegacion,
        ?string $cursoCodnum,
        ?string $cursoCodalf,
        ?string $cursoNombreEs,
        ?string $cursoNombreEn,
        ?string $cursoCentro,
        ?\DateTimeInterface $fechaInicioCurso,
        ?\DateTimeInterface $fechaFinCurso,
        ?int $numeroHoras,
        ?int $numeroSemanas,
        ?int $mes,
        ?int $anio,
        ?string $tipoCursoCodnum,
        ?string $tipoCursoNombreEs,
        ?string $tipoCursoNombreEn,
        ?string $estadoNombreEs,
        ?string $estadoNombreEn, 
        ?\DateTimeInterface $otraFechaInicio,
        ?\DateTimeInterface $otraFechaFin,
        ?string $tipoCursoCodalf = null
    ) {
        $this->codnum = $codnum;
        $this->fechaAlta = $fechaAlta;
        $this->fechaModificacion = $fechaModificacion;
        $this->referencia = $referencia;
        $this->tipoDocumentoCodigo = $tipoDocumentoCodigo;
        $this->numeroDocumento = $numeroDocumento;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->anyoAcademico = $anyoAcademico;
        $this->preTelefono = $preTelefono;
        $this->telefono = $telefono;
        $this->preMovil = $preMovil;
        $this->movil = $movil;
        $this->estadoPreferenciaId = $estadoPreferenciaId;
        $this->preferenciasObservaciones = $preferenciasObservaciones;
        $this->preferenciasMotivosDenegacion = $preferenciasMotivosDenegacion;
        $this->cursoCodnum = $cursoCodnum;
        $this->cursoCodalf = $cursoCodalf;
        $this->cursoNombreEs = $cursoNombreEs;
        $this->cursoNombreEn = $cursoNombreEn;
        $this->cursoCentro = $cursoCentro;
        $this->fechaInicioCurso = $fechaInicioCurso;
        $this->fechaFinCurso = $fechaFinCurso;
        $this->numeroHoras = $numeroHoras;
        $this->numeroSemanas = $numeroSemanas;
        $this->mes = $mes;
        $this->anio = $anio;
        $this->tipoCursoCodnum = $tipoCursoCodnum;
        $this->tipoCursoCodalf = $tipoCursoCodalf;
        $this->tipoCursoNombreEs = $tipoCursoNombreEs;
        $this->tipoCursoNombreEn = $tipoCursoNombreEn;
        $this->estadoNombreEs = $estadoNombreEs;
        $this->estadoNombreEn = $estadoNombreEn;
        $this->documento = trim((string) $tipoDocumentoCodigo . ' ' . (string) $numeroDocumento);
        $this->nombreCompleto = trim((string) $nombre . ' ' . (string) $apellidos);
        $this->cursoNombre = $cursoNombreEs ?: $cursoNombreEn;
        $this->tipoCursoNombre = $tipoCursoNombreEs ?: $tipoCursoNombreEn;
        $this->estadoPreferencia = $estadoNombreEs ?: $estadoNombreEn;
        $this->otraFechaInicio = $otraFechaInicio;
        $this->otraFechaFin    = $otraFechaFin;

    }

    public function getCodnum(): int
    {
        return $this->codnum;
    }

    public function getFechaAlta(): ?\DateTimeInterface
    {
        return $this->fechaAlta;
    }

    public function getFechaModificacion(): ?\DateTimeInterface
    {
        return $this->fechaModificacion;
    }

    public function getReferencia(): ?string
    {
        return $this->referencia;
    }

    public function getTipoDocumentoCodigo(): ?string
    {
        return $this->tipoDocumentoCodigo;
    }

    public function getNumeroDocumento(): ?string
    {
        return $this->numeroDocumento;
    }

    public function getDocumento(): ?string
    {
        return $this->documento !== '' ? $this->documento : null;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function getApellidos(): ?string
    {
        return $this->apellidos;
    }

    public function getNombreCompleto(): ?string
    {
        return $this->nombreCompleto !== '' ? $this->nombreCompleto : null;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getAnyoAcademico(): ?string
    {
        return $this->anyoAcademico;
    }

    public function getPreTelefono(): ?string
    {
        return $this->preTelefono;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function getTelefonoCompleto(): ?string
    {
        $telefono = trim((string) $this->preTelefono . ' ' . (string) $this->telefono);

        return $telefono !== '' ? $telefono : null;
    }

    public function getPreMovil(): ?string
    {
        return $this->preMovil;
    }

    public function getMovil(): ?string
    {
        return $this->movil;
    }

    public function getMovilCompleto(): ?string
    {
        $movil = trim((string) $this->preMovil . ' ' . (string) $this->movil);

        return $movil !== '' ? $movil : null;
    }

    public function getEstadoPreferenciaId(): ?string
    {
        return $this->estadoPreferenciaId;
    }

    public function getPreferenciasObservaciones(): ?string
    {
        return $this->preferenciasObservaciones;
    }

    public function getPreferenciasMotivosDenegacion(): ?string
    {
        return $this->preferenciasMotivosDenegacion;
    }

    public function getCursoCodnum(): ?string
    {
        return $this->cursoCodnum;
    }

    public function getCursoCodalf(): ?string
    {
        return $this->cursoCodalf;
    }

    public function getCursoNombreEs(): ?string
    {
        return $this->cursoNombreEs;
    }

    public function getCursoNombreEn(): ?string
    {
        return $this->cursoNombreEn;
    }

    public function getCursoNombre(): ?string
    {
        return $this->cursoNombre;
    }

    public function getCursoCentro(): ?string
    {
        return $this->cursoCentro;
    }

    public function getFechaInicioCurso(): ?\DateTimeInterface
    {
        return $this->fechaInicioCurso;
    }

    public function getFechaFinCurso(): ?\DateTimeInterface
    {
        return $this->fechaFinCurso;
    }

    public function getNumeroHoras(): ?int
    {
        return $this->numeroHoras;
    }

    public function getNumeroSemanas(): ?int
    {
        return $this->numeroSemanas;
    }

    public function getMes(): ?int
    {
        return $this->mes;
    }

    public function getAnio(): ?int
    {
        return $this->anio;
    }

    public function getTipoCursoCodnum(): ?string
    {
        return $this->tipoCursoCodnum;
    }

    public function getTipoCursoCodalf(): ?string
    {
        return $this->tipoCursoCodalf;
    }

    public function getTipoCursoNombreEs(): ?string
    {
        return $this->tipoCursoNombreEs;
    }

    public function getTipoCursoNombreEn(): ?string
    {
        return $this->tipoCursoNombreEn;
    }

    public function getTipoCursoNombre(): ?string
    {
        return $this->tipoCursoNombre;
    }

    public function getEstadoNombreEs(): ?string
    {
        return $this->estadoNombreEs;
    }

    public function getEstadoNombreEn(): ?string
    {
        return $this->estadoNombreEn;
    }

    public function getEstadoPreferencia(): ?string
    {
        return $this->estadoPreferencia;
    }

    public function getOtraFechaInicio() : ?\DateTimeInterface
    {
        return $this->otraFechaInicio;
    }

    public function getOtraFechaFin() : ?\DateTimeInterface
    {
        return $this->otraFechaFin;
    }
}
