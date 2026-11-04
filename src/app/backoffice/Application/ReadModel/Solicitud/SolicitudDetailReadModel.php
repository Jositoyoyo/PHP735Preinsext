<?php

namespace Backoffice\Application\ReadModel\Solicitud;

class SolicitudDetailReadModel
{
    /** @var string */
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
    private $tipoDocumentoNombreEs;

    /** @var string|null */
    private $tipoDocumentoNombreEn;

    /** @var string|null */
    private $numeroDocumento;

    /** @var string|null */
    private $nombre;

    /** @var string|null */
    private $apellidos;

    /** @var string|null */
    private $sexoCodigo;

    /** @var string|null */
    private $sexoNombreEs;

    /** @var string|null */
    private $sexoNombreEn;

    /** @var \DateTimeInterface|null */
    private $fechaNacimiento;

    /** @var string|null */
    private $paisNacionalidadCodigo;

    /** @var string|null */
    private $paisNacionalidadNombreEs;

    /** @var string|null */
    private $paisNacionalidadNombreEn;

    /** @var string|null */
    private $ocupacion;

    /** @var string|null */
    private $paisDomicilioCodigo;

    /** @var string|null */
    private $paisDomicilioNombreEs;

    /** @var string|null */
    private $paisDomicilioNombreEn;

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
    private $nivelEspanolCodigo;

    /** @var string|null */
    private $nivelEspanolNombreEs;

    /** @var string|null */
    private $nivelEspanolNombreEn;

    /** @var string|null */
    private $justiEstudioCodigo;

    /** @var string|null */
    private $justiEstudioNombreEs;

    /** @var string|null */
    private $justiEstudioNombreEn;

    /** @var string|null */
    private $tiempoEstudioCodigo;

    /** @var string|null */
    private $tiempoEstudioNombreEs;

    /** @var string|null */
    private $tiempoEstudioNombreEn;

    /** @var string|null */
    private $comoConoceCodigo;

    /** @var string|null */
    private $comoConoceNombreEs;

    /** @var string|null */
    private $comoConoceNombreEn;

    /** @var string|null */
    private $alojCheck;

    /** @var string|null */
    private $alojTipoCodigo;

    /** @var string|null */
    private $alojTipoNombreEs;

    /** @var string|null */
    private $alojTipoNombreEn;

    /** @var \DateTimeInterface|null */
    private $alojFechaInicio;

    /** @var \DateTimeInterface|null */
    private $alojFechaFin;

    /** @var string|null */
    private $alojFamilia;

    /** @var string|null */
    private $alojNoCheck;

    /** @var string|null */
    private $metodoPagoCodigo;

    /** @var string|null */
    private $metodoPagoNombreEs;

    /** @var string|null */
    private $metodoPagoNombreEn;

    /** @var string|null */
    private $aceptoCondiciones;

    /** @var string|null */
    private $consientoImagen;

    /** @var string|null */
    private $cursoCodnum;

    /** @var string|null */
    private $cursoCodalf;

    /** @var string|null */
    private $cursoNombreEs;

    /** @var string|null */
    private $cursoNombreEn;

    /** @var string|null */
    private $cursoCentro;

    /** @var string|null */
    private $cursoTipoCodalf;

    /** @var \DateTimeInterface|null */
    private $cursoFechaInicio;

    /** @var \DateTimeInterface|null */
    private $cursoFechaFin;

    /** @var string|null */
    private $cursoNumHoras;

    /** @var string|null */
    private $cursoNumSemanas;

    /** @var string|null */
    private $cursoMes;

    /** @var string|null */
    private $cursoAnio;

    /** @var string|null */
    private $cursoActivo;

    /** @var string|null */
    private $tipoCursoCodnum;

    /** @var string|null */
    private $tipoCursoNombreEs;

    /** @var string|null */
    private $tipoCursoNombreEn;

    /** @var string|null */
    private $anyoAcademico;

    /** @var string|null */
    private $otraFecha;

    /** @var \DateTimeInterface|null */
    private $otraFechaInicio;

    /** @var \DateTimeInterface|null */
    private $otraFechaFin;

    /** @var string|null */
    private $idiomaFormulario;

    /** @var string|null */
    private $estadoPreferenciaId;

    /** @var string|null */
    private $estadoPreferenciaNombreEs;

    /** @var string|null */
    private $estadoPreferenciaNombreEn;

    /** @var string|null */
    private $preferenciasObservaciones;

    /** @var string|null */
    private $preferenciasMotivosDenegacion;

    public function __construct(
        string $codnum,
        ?\DateTimeInterface $fechaAlta,
        ?\DateTimeInterface $fechaModificacion,
        ?string $referencia,
        ?string $tipoDocumentoCodigo,
        ?string $tipoDocumentoNombreEs,
        ?string $tipoDocumentoNombreEn,
        ?string $numeroDocumento,
        ?string $nombre,
        ?string $apellidos,
        ?string $sexoCodigo,
        ?string $sexoNombreEs,
        ?string $sexoNombreEn,
        ?\DateTimeInterface $fechaNacimiento,
        ?string $paisNacionalidadCodigo,
        ?string $paisNacionalidadNombreEs,
        ?string $paisNacionalidadNombreEn,
        ?string $ocupacion,
        ?string $paisDomicilioCodigo,
        ?string $paisDomicilioNombreEs,
        ?string $paisDomicilioNombreEn,
        ?string $domicilio,
        ?string $provinciaTexto,
        ?string $codigoPostal,
        ?string $preTelefono,
        ?string $telefono,
        ?string $preMovil,
        ?string $movil,
        ?string $email,
        ?string $nivelEspanolCodigo,
        ?string $nivelEspanolNombreEs,
        ?string $nivelEspanolNombreEn,
        ?string $justiEstudioCodigo,
        ?string $justiEstudioNombreEs,
        ?string $justiEstudioNombreEn,
        ?string $tiempoEstudioCodigo,
        ?string $tiempoEstudioNombreEs,
        ?string $tiempoEstudioNombreEn,
        ?string $comoConoceCodigo,
        ?string $comoConoceNombreEs,
        ?string $comoConoceNombreEn,
        ?string $alojCheck,
        ?string $alojTipoCodigo,
        ?string $alojTipoNombreEs,
        ?string $alojTipoNombreEn,
        ?\DateTimeInterface $alojFechaInicio,
        ?\DateTimeInterface $alojFechaFin,
        ?string $alojFamilia,
        ?string $alojNoCheck,
        ?string $metodoPagoCodigo,
        ?string $metodoPagoNombreEs,
        ?string $metodoPagoNombreEn,
        ?string $aceptoCondiciones,
        ?string $consientoImagen,
        ?string $cursoCodnum,
        ?string $cursoCodalf,
        ?string $cursoNombreEs,
        ?string $cursoNombreEn,
        ?string $cursoCentro,
        ?string $cursoTipoCodalf,
        ?\DateTimeInterface $cursoFechaInicio,
        ?\DateTimeInterface $cursoFechaFin,
        ?string $cursoNumHoras,
        ?string $cursoNumSemanas,
        ?string $cursoMes,
        ?string $cursoAnio,
        ?string $cursoActivo,
        ?string $tipoCursoCodnum,
        ?string $tipoCursoNombreEs,
        ?string $tipoCursoNombreEn,
        ?string $anyoAcademico,
        ?string $otraFecha,
        ?\DateTimeInterface $otraFechaInicio,
        ?\DateTimeInterface $otraFechaFin,
        ?string $idiomaFormulario,
        ?string $estadoPreferenciaId,
        ?string $estadoPreferenciaNombreEs,
        ?string $estadoPreferenciaNombreEn,
        ?string $preferenciasObservaciones,
        ?string $preferenciasMotivosDenegacion
    ) {
        $this->codnum = $codnum;
        $this->fechaAlta = $fechaAlta;
        $this->fechaModificacion = $fechaModificacion;
        $this->referencia = $referencia;
        $this->tipoDocumentoCodigo = $tipoDocumentoCodigo;
        $this->tipoDocumentoNombreEs = $tipoDocumentoNombreEs;
        $this->tipoDocumentoNombreEn = $tipoDocumentoNombreEn;
        $this->numeroDocumento = $numeroDocumento;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->sexoCodigo = $sexoCodigo;
        $this->sexoNombreEs = $sexoNombreEs;
        $this->sexoNombreEn = $sexoNombreEn;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->paisNacionalidadCodigo = $paisNacionalidadCodigo;
        $this->paisNacionalidadNombreEs = $paisNacionalidadNombreEs;
        $this->paisNacionalidadNombreEn = $paisNacionalidadNombreEn;
        $this->ocupacion = $ocupacion;
        $this->paisDomicilioCodigo = $paisDomicilioCodigo;
        $this->paisDomicilioNombreEs = $paisDomicilioNombreEs;
        $this->paisDomicilioNombreEn = $paisDomicilioNombreEn;
        $this->domicilio = $domicilio;
        $this->provinciaTexto = $provinciaTexto;
        $this->codigoPostal = $codigoPostal;
        $this->preTelefono = $preTelefono;
        $this->telefono = $telefono;
        $this->preMovil = $preMovil;
        $this->movil = $movil;
        $this->email = $email;
        $this->nivelEspanolCodigo = $nivelEspanolCodigo;
        $this->nivelEspanolNombreEs = $nivelEspanolNombreEs;
        $this->nivelEspanolNombreEn = $nivelEspanolNombreEn;
        $this->justiEstudioCodigo = $justiEstudioCodigo;
        $this->justiEstudioNombreEs = $justiEstudioNombreEs;
        $this->justiEstudioNombreEn = $justiEstudioNombreEn;
        $this->tiempoEstudioCodigo = $tiempoEstudioCodigo;
        $this->tiempoEstudioNombreEs = $tiempoEstudioNombreEs;
        $this->tiempoEstudioNombreEn = $tiempoEstudioNombreEn;
        $this->comoConoceCodigo = $comoConoceCodigo;
        $this->comoConoceNombreEs = $comoConoceNombreEs;
        $this->comoConoceNombreEn = $comoConoceNombreEn;
        $this->alojCheck = $alojCheck;
        $this->alojTipoCodigo = $alojTipoCodigo;
        $this->alojTipoNombreEs = $alojTipoNombreEs;
        $this->alojTipoNombreEn = $alojTipoNombreEn;
        $this->alojFechaInicio = $alojFechaInicio;
        $this->alojFechaFin = $alojFechaFin;
        $this->alojFamilia = $alojFamilia;
        $this->alojNoCheck = $alojNoCheck;
        $this->metodoPagoCodigo = $metodoPagoCodigo;
        $this->metodoPagoNombreEs = $metodoPagoNombreEs;
        $this->metodoPagoNombreEn = $metodoPagoNombreEn;
        $this->aceptoCondiciones = $aceptoCondiciones;
        $this->consientoImagen = $consientoImagen;
        $this->cursoCodnum = $cursoCodnum;
        $this->cursoCodalf = $cursoCodalf;
        $this->cursoNombreEs = $cursoNombreEs;
        $this->cursoNombreEn = $cursoNombreEn;
        $this->cursoCentro = $cursoCentro;
        $this->cursoTipoCodalf = $cursoTipoCodalf;
        $this->cursoFechaInicio = $cursoFechaInicio;
        $this->cursoFechaFin = $cursoFechaFin;
        $this->cursoNumHoras = $cursoNumHoras;
        $this->cursoNumSemanas = $cursoNumSemanas;
        $this->cursoMes = $cursoMes;
        $this->cursoAnio = $cursoAnio;
        $this->cursoActivo = $cursoActivo;
        $this->tipoCursoCodnum = $tipoCursoCodnum;
        $this->tipoCursoNombreEs = $tipoCursoNombreEs;
        $this->tipoCursoNombreEn = $tipoCursoNombreEn;
        $this->anyoAcademico = $anyoAcademico;
        $this->otraFecha = $otraFecha;
        $this->otraFechaInicio = $otraFechaInicio;
        $this->otraFechaFin = $otraFechaFin;
        $this->idiomaFormulario = $idiomaFormulario;
        $this->estadoPreferenciaId = $estadoPreferenciaId;
        $this->estadoPreferenciaNombreEs = $estadoPreferenciaNombreEs;
        $this->estadoPreferenciaNombreEn = $estadoPreferenciaNombreEn;
        $this->preferenciasObservaciones = $preferenciasObservaciones;
        $this->preferenciasMotivosDenegacion = $preferenciasMotivosDenegacion;
    }

    public function getCodnum(): string { return $this->codnum; }
    public function getFechaAlta(): ?\DateTimeInterface { return $this->fechaAlta; }
    public function getFechaModificacion(): ?\DateTimeInterface { return $this->fechaModificacion; }
    public function getReferencia(): ?string { return $this->referencia; }
    public function getTipoDocumentoCodigo(): ?string { return $this->tipoDocumentoCodigo; }
    public function getTipoDocumentoNombreEs(): ?string { return $this->tipoDocumentoNombreEs; }
    public function getTipoDocumentoNombreEn(): ?string { return $this->tipoDocumentoNombreEn; }
    public function getNumeroDocumento(): ?string { return $this->numeroDocumento; }
    public function getNombre(): ?string { return $this->nombre; }
    public function getApellidos(): ?string { return $this->apellidos; }
    public function getSexoCodigo(): ?string { return $this->sexoCodigo; }
    public function getSexoNombreEs(): ?string { return $this->sexoNombreEs; }
    public function getSexoNombreEn(): ?string { return $this->sexoNombreEn; }
    public function getFechaNacimiento(): ?\DateTimeInterface { return $this->fechaNacimiento; }
    public function getPaisNacionalidadCodigo(): ?string { return $this->paisNacionalidadCodigo; }
    public function getPaisNacionalidadNombreEs(): ?string { return $this->paisNacionalidadNombreEs; }
    public function getPaisNacionalidadNombreEn(): ?string { return $this->paisNacionalidadNombreEn; }
    public function getOcupacion(): ?string { return $this->ocupacion; }
    public function getPaisDomicilioCodigo(): ?string { return $this->paisDomicilioCodigo; }
    public function getPaisDomicilioNombreEs(): ?string { return $this->paisDomicilioNombreEs; }
    public function getPaisDomicilioNombreEn(): ?string { return $this->paisDomicilioNombreEn; }
    public function getDomicilio(): ?string { return $this->domicilio; }
    public function getProvinciaTexto(): ?string { return $this->provinciaTexto; }
    public function getCodigoPostal(): ?string { return $this->codigoPostal; }
    public function getPreTelefono(): ?string { return $this->preTelefono; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function getPreMovil(): ?string { return $this->preMovil; }
    public function getMovil(): ?string { return $this->movil; }
    public function getEmail(): ?string { return $this->email; }
    public function getNivelEspanolCodigo(): ?string { return $this->nivelEspanolCodigo; }
    public function getNivelEspanolNombreEs(): ?string { return $this->nivelEspanolNombreEs; }
    public function getNivelEspanolNombreEn(): ?string { return $this->nivelEspanolNombreEn; }
    public function getJustiEstudioCodigo(): ?string { return $this->justiEstudioCodigo; }
    public function getJustiEstudioNombreEs(): ?string { return $this->justiEstudioNombreEs; }
    public function getJustiEstudioNombreEn(): ?string { return $this->justiEstudioNombreEn; }
    public function getTiempoEstudioCodigo(): ?string { return $this->tiempoEstudioCodigo; }
    public function getTiempoEstudioNombreEs(): ?string { return $this->tiempoEstudioNombreEs; }
    public function getTiempoEstudioNombreEn(): ?string { return $this->tiempoEstudioNombreEn; }
    public function getComoConoceCodigo(): ?string { return $this->comoConoceCodigo; }
    public function getComoConoceNombreEs(): ?string { return $this->comoConoceNombreEs; }
    public function getComoConoceNombreEn(): ?string { return $this->comoConoceNombreEn; }
    public function getAlojCheck(): ?string { return $this->alojCheck; }
    public function getAlojTipoCodigo(): ?string { return $this->alojTipoCodigo; }
    public function getAlojTipoNombreEs(): ?string { return $this->alojTipoNombreEs; }
    public function getAlojTipoNombreEn(): ?string { return $this->alojTipoNombreEn; }
    public function getAlojFechaInicio(): ?\DateTimeInterface { return $this->alojFechaInicio; }
    public function getAlojFechaFin(): ?\DateTimeInterface { return $this->alojFechaFin; }
    public function getAlojFamilia(): ?string { return $this->alojFamilia; }
    public function getAlojNoCheck(): ?string { return $this->alojNoCheck; }
    public function getMetodoPagoCodigo(): ?string { return $this->metodoPagoCodigo; }
    public function getMetodoPagoNombreEs(): ?string { return $this->metodoPagoNombreEs; }
    public function getMetodoPagoNombreEn(): ?string { return $this->metodoPagoNombreEn; }
    public function getAceptoCondiciones(): ?string { return $this->aceptoCondiciones; }
    public function getConsientoImagen(): ?string { return $this->consientoImagen; }
    public function getCursoCodnum(): ?string { return $this->cursoCodnum; }
    public function getCursoCodalf(): ?string { return $this->cursoCodalf; }
    public function getCursoNombreEs(): ?string { return $this->cursoNombreEs; }
    public function getCursoNombreEn(): ?string { return $this->cursoNombreEn; }
    public function getCursoCentro(): ?string { return $this->cursoCentro; }
    public function getCursoTipoCodalf(): ?string { return $this->cursoTipoCodalf; }
    public function getCursoFechaInicio(): ?\DateTimeInterface { return $this->cursoFechaInicio; }
    public function getCursoFechaFin(): ?\DateTimeInterface { return $this->cursoFechaFin; }
    public function getCursoNumHoras(): ?string { return $this->cursoNumHoras; }
    public function getCursoNumSemanas(): ?string { return $this->cursoNumSemanas; }
    public function getCursoMes(): ?string { return $this->cursoMes; }
    public function getCursoAnio(): ?string { return $this->cursoAnio; }
    public function getCursoActivo(): ?string { return $this->cursoActivo; }
    public function getTipoCursoCodnum(): ?string { return $this->tipoCursoCodnum; }
    public function getTipoCursoNombreEs(): ?string { return $this->tipoCursoNombreEs; }
    public function getTipoCursoNombreEn(): ?string { return $this->tipoCursoNombreEn; }
    public function getAnyoAcademico(): ?string { return $this->anyoAcademico; }
    public function getOtraFecha(): ?string { return $this->otraFecha; }
    public function getOtraFechaInicio(): ?\DateTimeInterface { return $this->otraFechaInicio; }
    public function getOtraFechaFin(): ?\DateTimeInterface { return $this->otraFechaFin; }
    public function getIdiomaFormulario(): ?string { return $this->idiomaFormulario; }
    public function getEstadoPreferenciaId(): ?string { return $this->estadoPreferenciaId; }
    public function getEstadoPreferenciaNombreEs(): ?string { return $this->estadoPreferenciaNombreEs; }
    public function getEstadoPreferenciaNombreEn(): ?string { return $this->estadoPreferenciaNombreEn; }
    public function getPreferenciasObservaciones(): ?string { return $this->preferenciasObservaciones; }
    public function getPreferenciasMotivosDenegacion(): ?string { return $this->preferenciasMotivosDenegacion; }

    public function getDocumento(): ?string { return $this->joinValues($this->tipoDocumentoNombreEs, $this->numeroDocumento); }
    public function getNombreCompleto(): ?string { return $this->joinValues($this->nombre, $this->apellidos); }
    public function getTelefonoCompleto(): ?string { return $this->joinValues($this->preTelefono, $this->telefono); }
    public function getMovilCompleto(): ?string { return $this->joinValues($this->preMovil, $this->movil); }
    public function getEstado(): ?string { return $this->estadoPreferenciaNombreEs ?: $this->estadoPreferenciaNombreEn; }
    public function getTipoCursoNombre(): ?string { return $this->tipoCursoNombreEs ?: $this->tipoCursoNombreEn; }
    public function getSexo(): ?string { return $this->sexoNombreEs ?: $this->sexoCodigo; }
    public function getPaisNacionalidad(): ?string { return $this->paisNacionalidadNombreEs ?: $this->paisNacionalidadCodigo; }
    public function getPaisDomicilio(): ?string { return $this->paisDomicilioNombreEs ?: $this->paisDomicilioCodigo; }
    public function getNivelEspanol(): ?string { return $this->nivelEspanolNombreEs ?: $this->nivelEspanolCodigo; }
    public function getJustiEstudio(): ?string { return $this->justiEstudioNombreEs ?: $this->justiEstudioCodigo; }
    public function getTiempoEstudio(): ?string { return $this->tiempoEstudioNombreEs ?: $this->tiempoEstudioCodigo; }
    public function getComoConoce(): ?string { return $this->comoConoceNombreEs ?: $this->comoConoceCodigo; }
    public function getAlojTipo(): ?string { return $this->alojTipoNombreEs ?: $this->alojTipoCodigo; }
    public function getMetodoPago(): ?string { return $this->metodoPagoNombreEs ?: $this->metodoPagoCodigo; }

    public function getCursoNombre(): ?string 
    { 
        return $this->cursoNombreEs ?: $this->cursoNombreEn; 
    }

    public function getCursoDescripcion(): ?string
    {
        if ($this->cursoCodalf !== null) 
        {
            return $this->cursoCodalf . ' - ' . $this->getCursoNombre();
        }

        return $this->cursoCodalf ?: $this->getCursoNombre();
    }

    public function tieneAlojamiento(): bool { return strtoupper((string) $this->alojCheck) === 'S'; }
    public function getIdEstado(): ?string { return $this->estadoPreferenciaId; }
    public function getObservaciones(): ?string { return $this->preferenciasObservaciones; }
    public function getMotivosDenegacion(): ?string { return $this->preferenciasMotivosDenegacion; }
    public function getNom1(): ?string { return $this->tipoCursoNombreEs; }
    public function getNom3(): ?string { return $this->tipoCursoNombreEn; }
    public function getMes(): ?string { return $this->cursoMes; }
    public function getAnio(): ?string { return $this->cursoAnio; }
    public function getNomid1(): ?string { return $this->cursoNombreEs; }
    public function getNomid3(): ?string { return $this->cursoNombreEn; }
    public function getCentro(): ?string { return $this->cursoCentro; }
    public function getNumhor(): ?string { return $this->cursoNumHoras; }
    public function getNumSemanas(): ?string { return $this->cursoNumSemanas; }

    private function joinValues(?string $first, ?string $second): ?string
    {
        $value = trim((string) $first . ' ' . (string) $second);
        return $value !== '' ? $value : null;
    }
}
