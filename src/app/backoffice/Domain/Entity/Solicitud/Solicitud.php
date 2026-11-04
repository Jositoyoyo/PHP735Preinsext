<?php

namespace Backoffice\Domain\Entity\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDocumentoItemReadModel;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;

class Solicitud
{
    /** @var string */
    private $codnum;

    /** @var string|null */
    private $referencia;

    /** @var \DateTimeInterface|null */
    private $fechaAlta;

    /** @var \DateTimeInterface|null */
    private $fechaModificacion;

    /** @var string|null */
    private $tipodoc;

    /** @var string|null */
    private $numdoc;

    /** @var string|null */
    private $nombre;

    /** @var string|null */
    private $apellidos;

    /** @var string|null */
    private $sexo;

    /** @var \DateTimeInterface|null */
    private $fechaNacimiento;

    /** @var string|null */
    private $paisNacionalidad;

    /** @var string|null */
    private $ocupacion;

    /** @var string|null */
    private $paisDomicilio;

    /** @var string|null */
    private $domicilio;

    /** @var string|null */
    private $provinciaTexto;

    /** @var string|null */
    private $codigoPostal;

    /** @var string|null */
    private $preTelefono;

    /** @var string|null */
    private $telefono;

    /** @var string|null */
    private $preMovil;

    /** @var string|null */
    private $movil;

    /** @var string|null */
    private $email;

    /** @var string|null */
    private $anyoAcademico;

    /** @var string|null */
    private $tipoCodnum;

    /** @var string|null */
    private $cursoCodnum;

    /** @var string|null */
    private $cursoCodalf;

    /** @var string|null */
    private $idEstado;

    /** @var string|null */
    private $nivelEspanol;

    /** @var string|null */
    private $justiEstudio;

    /** @var string|null */
    private $tiempoEstudio;

    /** @var string|null */
    private $comoConoce;

    /** @var string|null */
    private $alojCheck;

    /** @var string|null */
    private $alojTipo;

    /** @var \DateTimeInterface|null */
    private $alojFechaInicio;

    /** @var \DateTimeInterface|null */
    private $alojFechaFin;

    /** @var string|null */
    private $alojFamilia;

    /** @var string|null */
    private $alojNoCheck;

    /** @var string|null */
    private $metodoPago;

    /** @var string|null */
    private $otraFecha;

    /** @var \DateTimeInterface|null */
    private $otraFechaInicio;

    /** @var \DateTimeInterface|null */
    private $otraFechaFin;

    /** @var string|null */
    private $aceptoCondiciones;

    /** @var string|null */
    private $consientoImagen;

    /** @var string|null */
    private $idiomaFormulario;

    /** @var string|null */
    private $observaciones;

    /** @var string|null */
    private $motivosDenegacion;

    /** @var SolicitudPreferencias|null */
    private $preferencias;

    /** @var Curso|null */
    private $curso;

    /** @var TipoCurso|null */
    private $tipoCurso;

    /** @var SolicitudDocumentoItemReadModel[] */
    private $documentos = [];

    /** @var array<string,string|null> */
    private $catalogDescriptions = [];


    public function __construct(
        string $codnum,
        ?string $referencia,
        ?\DateTimeInterface $fechaAlta,
        ?\DateTimeInterface $fechaModificacion,
        ?string $tipodoc,
        ?string $numdoc,
        ?string $nombre,
        ?string $apellidos,
        ?string $email,
        ?string $anyoAcademico,
        ?string $tipoCodnum,
        ?string $cursoCodnum,
        ?string $cursoCodalf,
        ?string $idEstado,
        ?string $sexo = null,
        ?\DateTimeInterface $fechaNacimiento = null,
        ?string $paisNacionalidad = null,
        ?string $ocupacion = null,
        ?string $paisDomicilio = null,
        ?string $domicilio = null,
        ?string $provinciaTexto = null,
        ?string $codigoPostal = null,
        ?string $preTelefono = null,
        ?string $telefono = null,
        ?string $preMovil = null,
        ?string $movil = null,
        ?string $nivelEspanol = null,
        ?string $justiEstudio = null,
        ?string $tiempoEstudio = null,
        ?string $comoConoce = null,
        ?string $alojCheck = null,
        ?string $alojTipo = null,
        ?\DateTimeInterface $alojFechaInicio = null,
        ?\DateTimeInterface $alojFechaFin = null,
        ?string $alojFamilia = null,
        ?string $alojNoCheck = null,
        ?string $metodoPago = null,
        ?string $otraFecha = null,
        ?\DateTimeInterface $otraFechaInicio = null,
        ?\DateTimeInterface $otraFechaFin = null,
        ?string $aceptoCondiciones = null,
        ?string $consientoImagen = null,
        ?string $idiomaFormulario = null,
        ?string $observaciones = null,
        ?string $motivosDenegacion = null
    ) {
        $this->codnum = $codnum;
        $this->referencia = $referencia;
        $this->fechaAlta = $fechaAlta;
        $this->fechaModificacion = $fechaModificacion;
        $this->tipodoc = $tipodoc;
        $this->numdoc = $numdoc;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->anyoAcademico = $anyoAcademico;
        $this->tipoCodnum = $tipoCodnum;
        $this->cursoCodnum = $cursoCodnum;
        $this->cursoCodalf = $cursoCodalf;
        $this->idEstado = $idEstado;
        $this->sexo = $sexo;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->paisNacionalidad = $paisNacionalidad;
        $this->ocupacion = $ocupacion;
        $this->paisDomicilio = $paisDomicilio;
        $this->domicilio = $domicilio;
        $this->provinciaTexto = $provinciaTexto;
        $this->codigoPostal = $codigoPostal;
        $this->preTelefono = $preTelefono;
        $this->telefono = $telefono;
        $this->preMovil = $preMovil;
        $this->movil = $movil;
        $this->nivelEspanol = $nivelEspanol;
        $this->justiEstudio = $justiEstudio;
        $this->tiempoEstudio = $tiempoEstudio;
        $this->comoConoce = $comoConoce;
        $this->alojCheck = $alojCheck;
        $this->alojTipo = $alojTipo;
        $this->alojFechaInicio = $alojFechaInicio;
        $this->alojFechaFin = $alojFechaFin;
        $this->alojFamilia = $alojFamilia;
        $this->alojNoCheck = $alojNoCheck;
        $this->metodoPago = $metodoPago;
        $this->otraFecha = $otraFecha;
        $this->otraFechaInicio = $otraFechaInicio;
        $this->otraFechaFin = $otraFechaFin;
        $this->aceptoCondiciones = $aceptoCondiciones;
        $this->consientoImagen = $consientoImagen;
        $this->idiomaFormulario = $idiomaFormulario;
        $this->observaciones = $observaciones;
        $this->motivosDenegacion = $motivosDenegacion;
    }
 
    public function getCodnum(): string { return $this->codnum; }
    public function setCodnum(string $codnum): void { $this->codnum = $codnum; }

    public function getReferencia(): ?string { return $this->referencia; }
    public function setReferencia(?string $referencia): void { $this->referencia = $referencia; }

    public function getFechaAlta(): ?\DateTimeInterface { return $this->fechaAlta; }
    public function getFalta(): ?\DateTimeInterface { return $this->fechaAlta; }
    public function setFechaAlta(?\DateTimeInterface $fechaAlta): void { $this->fechaAlta = $fechaAlta; }
    public function setFalta(?\DateTimeInterface $falta): void { $this->fechaAlta = $falta; }

    public function getFechaModificacion(): ?\DateTimeInterface { return $this->fechaModificacion; }
    public function getFmodif(): ?\DateTimeInterface { return $this->fechaModificacion; }
    public function setFechaModificacion(?\DateTimeInterface $fechaModificacion): void { $this->fechaModificacion = $fechaModificacion; }
    public function setFmodif(?\DateTimeInterface $fmodif): void { $this->fechaModificacion = $fmodif; }

    public function getTipodoc(): ?string { return $this->tipodoc; }
    public function setTipodoc(?string $tipodoc): void { $this->tipodoc = $tipodoc; }

    public function getNumdoc(): ?string { return $this->numdoc; }
    public function setNumdoc(?string $numdoc): void { $this->numdoc = $numdoc; }

    public function getNombre(): ?string { return $this->nombre; }
    public function setNombre(?string $nombre): void { $this->nombre = $nombre; }

    public function getApellidos(): ?string { return $this->apellidos; }
    public function setApellidos(?string $apellidos): void { $this->apellidos = $apellidos; }

    public function getSexo(): ?string { return $this->catalogDescription('sexo', $this->sexo); }
    public function setSexo(?string $sexo): void { $this->sexo = $sexo; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): void { $this->email = $email; }

    public function getFechaNacimiento(): ?\DateTimeInterface { return $this->fechaNacimiento; }
    public function getDatnacto(): ?\DateTimeInterface { return $this->fechaNacimiento; }
    public function setFechaNacimiento(?\DateTimeInterface $fechaNacimiento): void { $this->fechaNacimiento = $fechaNacimiento; }
    public function setDatnacto(?\DateTimeInterface $datnacto): void { $this->fechaNacimiento = $datnacto; }

    public function getPaisNacionalidad(): ?string { return $this->catalogDescription('paisNacionalidad', $this->paisNacionalidad); }
    public function getPaiNacional(): ?string { return $this->paisNacionalidad; }
    public function setPaisNacionalidad(?string $paisNacionalidad): void { $this->paisNacionalidad = $paisNacionalidad; }
    public function setPaiNacional(?string $paiNacional): void { $this->paisNacionalidad = $paiNacional; }

    public function getOcupacion(): ?string { return $this->ocupacion; }
    public function setOcupacion(?string $ocupacion): void { $this->ocupacion = $ocupacion; }

    public function getPaisDomicilio(): ?string { return $this->catalogDescription('paisDomicilio', $this->paisDomicilio); }
    public function getPaiDom(): ?string { return $this->paisDomicilio; }
    public function setPaisDomicilio(?string $paisDomicilio): void { $this->paisDomicilio = $paisDomicilio; }
    public function setPaiDom(?string $paiDom): void { $this->paisDomicilio = $paiDom; }

    public function getDomicilio(): ?string { return $this->domicilio; }
    public function getDomdom(): ?string { return $this->domicilio; }
    public function setDomicilio(?string $domicilio): void { $this->domicilio = $domicilio; }
    public function setDomdom(?string $domdom): void { $this->domicilio = $domdom; }

    public function getProvinciaTexto(): ?string { return $this->provinciaTexto; }
    public function getPrvdom(): ?string { return $this->provinciaTexto; }
    public function setProvinciaTexto(?string $provinciaTexto): void { $this->provinciaTexto = $provinciaTexto; }
    public function setPrvdom(?string $prvdom): void { $this->provinciaTexto = $prvdom; }

    public function getCodigoPostal(): ?string { return $this->codigoPostal; }
    public function getCpodom(): ?string { return $this->codigoPostal; }
    public function setCodigoPostal(?string $codigoPostal): void { $this->codigoPostal = $codigoPostal; }
    public function setCpodom(?string $cpodom): void { $this->codigoPostal = $cpodom; }

    public function getPreTelefono(): ?string { return $this->preTelefono; }
    public function setPreTelefono(?string $preTelefono): void { $this->preTelefono = $preTelefono; }

    public function getTelefono(): ?string { return $this->telefono; }
    public function setTelefono(?string $telefono): void { $this->telefono = $telefono; }

    public function getPreMovil(): ?string { return $this->preMovil; }
    public function setPreMovil(?string $preMovil): void { $this->preMovil = $preMovil; }

    public function getMovil(): ?string { return $this->movil; }
    public function setMovil(?string $movil): void { $this->movil = $movil; }

    public function getAnyoAcademico(): ?string { return $this->anyoAcademico; }
    public function getAnyAnyaca(): ?string { return $this->anyoAcademico; }
    public function setAnyoAcademico(?string $anyoAcademico): void { $this->anyoAcademico = $anyoAcademico; }
    public function setAnyAnyaca(?string $anyAnyaca): void { $this->anyoAcademico = $anyAnyaca; }

    public function getTipoCodnum(): ?string { return $this->tipoCodnum; }
    public function setTipoCodnum(?string $tipoCodnum): void { $this->tipoCodnum = $tipoCodnum; }

    public function getCursoCodnum(): ?string { return $this->cursoCodnum; }
    public function setCursoCodnum(?string $cursoCodnum): void { $this->cursoCodnum = $cursoCodnum; }

    public function getCursoCodalf(): ?string { return $this->cursoCodalf; }
    public function setCursoCodalf(?string $cursoCodalf): void { $this->cursoCodalf = $cursoCodalf; }

    public function getIdEstado(): ?string { return $this->idEstado; }
    public function setIdEstado(?string $idEstado): void { $this->idEstado = $idEstado; }

    public function getNivelEspanol(): ?string { return $this->catalogDescription('nivelEspanol', $this->nivelEspanol); }
    public function setNivelEspanol(?string $nivelEspanol): void { $this->nivelEspanol = $nivelEspanol; }

    public function getJustiEstudio(): ?string { return $this->catalogDescription('justiEstudio', $this->justiEstudio); }
    public function setJustiEstudio(?string $justiEstudio): void { $this->justiEstudio = $justiEstudio; }

    public function getTiempoEstudio(): ?string { return $this->catalogDescription('tiempoEstudio', $this->tiempoEstudio); }
    public function setTiempoEstudio(?string $tiempoEstudio): void { $this->tiempoEstudio = $tiempoEstudio; }

    public function getComoConoce(): ?string { return $this->catalogDescription('comoConoce', $this->comoConoce); }
    public function setComoConoce(?string $comoConoce): void { $this->comoConoce = $comoConoce; }

    public function getAlojCheck(): ?string { return $this->alojCheck; }
    public function setAlojCheck(?string $alojCheck): void { $this->alojCheck = $alojCheck; }

    public function getAlojTipo(): ?string { return $this->catalogDescription('alojTipo', $this->alojTipo); }
    public function setAlojTipo(?string $alojTipo): void { $this->alojTipo = $alojTipo; }

    public function getAlojFechaInicio(): ?\DateTimeInterface { return $this->alojFechaInicio; }
    public function getAlojFini(): ?\DateTimeInterface { return $this->alojFechaInicio; }
    public function setAlojFechaInicio(?\DateTimeInterface $alojFechaInicio): void { $this->alojFechaInicio = $alojFechaInicio; }
    public function setAlojFini(?\DateTimeInterface $alojFini): void { $this->alojFechaInicio = $alojFini; }

    public function getAlojFechaFin(): ?\DateTimeInterface { return $this->alojFechaFin; }
    public function getAlojFfin(): ?\DateTimeInterface { return $this->alojFechaFin; }
    public function setAlojFechaFin(?\DateTimeInterface $alojFechaFin): void { $this->alojFechaFin = $alojFechaFin; }
    public function setAlojFfin(?\DateTimeInterface $alojFfin): void { $this->alojFechaFin = $alojFfin; }

    public function getAlojFamilia(): ?string { return $this->alojFamilia; }
    public function setAlojFamilia(?string $alojFamilia): void { $this->alojFamilia = $alojFamilia; }

    public function getAlojNoCheck(): ?string { return $this->alojNoCheck; }
    public function setAlojNoCheck(?string $alojNoCheck): void { $this->alojNoCheck = $alojNoCheck; }

    public function getMetodoPago(): ?string { return $this->catalogDescription('metodoPago', $this->metodoPago); }
    public function setMetodoPago(?string $metodoPago): void { $this->metodoPago = $metodoPago; }

    public function getOtraFecha(): ?string { return $this->otraFecha; }
    public function setOtraFecha(?string $otraFecha): void { $this->otraFecha = $otraFecha; }

    public function getOtraFechaInicio(): ?\DateTimeInterface { return $this->otraFechaInicio; }
    public function getOtraFini(): ?\DateTimeInterface { return $this->otraFechaInicio; }
    public function setOtraFechaInicio(?\DateTimeInterface $otraFechaInicio): void { $this->otraFechaInicio = $otraFechaInicio; }
    public function setOtraFini(?\DateTimeInterface $otraFini): void { $this->otraFechaInicio = $otraFini; }

    public function getOtraFechaFin(): ?\DateTimeInterface { return $this->otraFechaFin; }
    public function getOtraFfin(): ?\DateTimeInterface { return $this->otraFechaFin; }
    public function setOtraFechaFin(?\DateTimeInterface $otraFechaFin): void { $this->otraFechaFin = $otraFechaFin; }
    public function setOtraFfin(?\DateTimeInterface $otraFfin): void { $this->otraFechaFin = $otraFfin; }

    public function getAceptoCondiciones(): ?string { return $this->aceptoCondiciones; }
    public function setAceptoCondiciones(?string $aceptoCondiciones): void { $this->aceptoCondiciones = $aceptoCondiciones; }

    public function getConsientoImagen(): ?string { return $this->consientoImagen; }
    public function setConsientoImagen(?string $consientoImagen): void { $this->consientoImagen = $consientoImagen; }

    public function getIdiomaFormulario(): ?string { return $this->idiomaFormulario; }
    public function setIdiomaFormulario(?string $idiomaFormulario): void { $this->idiomaFormulario = $idiomaFormulario; }

    public function getObservaciones(): ?string { return $this->observaciones; }
    public function setObservaciones(?string $observaciones): void { $this->observaciones = $observaciones; }

    public function getMotivosDenegacion(): ?string { return $this->motivosDenegacion; }
    public function setMotivosDenegacion(?string $motivosDenegacion): void { $this->motivosDenegacion = $motivosDenegacion; }

    public function getPreferencias(): ?SolicitudPreferencias { return $this->preferencias; }
    public function setPreferencias(?SolicitudPreferencias $preferencias): void { $this->preferencias = $preferencias; }

    public function getCurso(): ?Curso { return $this->curso; }
    public function setCurso(?Curso $curso): void { $this->curso = $curso; }

    public function getTipoCurso(): ?TipoCurso { return $this->tipoCurso; }
    public function setTipoCurso(?TipoCurso $tipoCurso): void { $this->tipoCurso = $tipoCurso; }

    public function setDocumentos(array $documentos) : void { $this->documentos = $documentos; }
    public function getDocumentos() : array { return $this->documentos; }

    public function applyCatalogDescriptions(array $descriptions): void
    {
        $this->catalogDescriptions = $descriptions;
    }

    public function getDocumento(): string
    {
        return trim((string) $this->catalogDescription('tipodoc', $this->tipodoc) . ' ' . (string) $this->numdoc);
    }

    public function getSexoCodigo(): ?string { return $this->sexo; }
    public function getTipodocCodigo(): ?string { return $this->tipodoc; }
    public function getPaisNacionalidadCodigo(): ?string { return $this->paisNacionalidad; }
    public function getPaisDomicilioCodigo(): ?string { return $this->paisDomicilio; }
    public function getNivelEspanolCodigo(): ?string { return $this->nivelEspanol; }
    public function getJustiEstudioCodigo(): ?string { return $this->justiEstudio; }
    public function getTiempoEstudioCodigo(): ?string { return $this->tiempoEstudio; }
    public function getComoConoceCodigo(): ?string { return $this->comoConoce; }
    public function getAlojTipoCodigo(): ?string { return $this->alojTipo; }
    public function getMetodoPagoCodigo(): ?string { return $this->metodoPago; }

    public function getNombreCompleto(): string
    {
        return trim((string) $this->nombre . ' ' . (string) $this->apellidos);
    }

    public function tieneAlojamiento(): bool
    {
        return $this->alojCheck === 'S';
    }

    public function usaFechasAlternativas(): bool
    {
        return $this->otraFecha === 'S';
    }

    private function catalogDescription(string $key, ?string $fallback): ?string
    {
        return array_key_exists($key, $this->catalogDescriptions)
            ? $this->catalogDescriptions[$key]
            : $fallback;
    }

}
