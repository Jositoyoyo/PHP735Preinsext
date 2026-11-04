<?php

namespace Preinsext\Domain\Entity;

use Preinsext\Domain\Entity\Documentacion;
use Base\Shared\Domain\Services\Referencia\GeneradorReferencias;

class Solicitud
{
    /** @var string|null */
    private $codnum;
    /** @var \DateTime|null */
    private $falta;
    /** @var \DateTime|null */
    private $fmodif;
    /** @var string|null */
    private $referencia;
    /** @var string|null */
    private $tipodoc;
    /** @var string|null */
    private $numdoc;

    // Datos personales
    /** @var string|null */
    private $nombre;
    /** @var string|null */
    private $apellidos;
    /** @var string|null */
    private $sexo;

    // Datos nacimiento
    /** @var \DateTime|null */
    private $datnacto;
    /** @var string|null */
    private $pai_nacional;

    // Profesión / estudios
    /** @var string|null */
    private $ocupacion;

    // Domicilio
    /** @var string|null */
    private $pai_dom;
    /** @var string|null */
    private $domdom;
    /** @var string|null */
    private $prvdom;
    /** @var string|null */
    private $cpodom;

    // Teléfonos
    /** @var string|null */
    private $pre_telefono;
    /** @var string|null */
    private $telefono;
    /** @var string|null */
    private $pre_movil;
    /** @var string|null */
    private $movil;

    // Email
    /** @var string|null */
    private $email;

    // Información adicional
    /** @var string|null */
    private $nivel_espanol;
    /** @var string|null */
    private $justi_estudio;
    /** @var string|null */
    private $tiempo_estudio;
    /** @var string|null */
    private $como_conoce;

    // Alojamiento
    /** @var string|null */
    private $aloj_check;
    /** @var string|null */
    private $aloj_tipo;
    /** @var \DateTime|null */
    private $aloj_fini;
    /** @var \DateTime|null */
    private $aloj_ffin;
    /** @var string|null */
    private $aloj_familia;
    /** @var string|null */
    private $aloj_no_check;
    /** @var object|null */
    private $alojamiento;

    // Documentos y pagos
    /** @var string|null */
    private $metodo_pago;
    /** @var array */
    private $documentos = [];

    // Tipo Curso
    /** @var object|null */
    private $tipo_curso;
    /** @var string|null */
    private $tipo_codnum;

     // Curso
    /** @var object|null */
    private $curso;
    /** @var string|null */
    private $curso_codalf;
    /** @var string|null */
    private $curso_codnum;
    /** @var string|null */
    private $any_anyaca;
    /** @var string|null */
    private $otra_fecha;
    /** @var \DateTime|null */
    private $otra_fini;
    /** @var \DateTime|null */
    private $otra_ffin;

    // Estado
    /** @var string|null */
    private $id_estado;
    /** @var string|null */
    private $observaciones;
    /** @var string|null */
    private $motivos_denegacion;

    // Documentos asociados
    /** @var Documentacion|null */
    private $doc_dni;
    /** @var Documentacion|null */
    private $doc_autorizacion;

    /** @var string|null */
    private $acepto_condiciones;
    /** @var string|null */
    private $acepto_politica;
    /** @var string|null */
    private $consiento_imagen;

    /** @var string|null */
    private $idioma_formulario;


    // -------------------
    // Constructores / Fábricas
    // -------------------
    private function __construct() {}

    public static function nuevaSolicitud(
        string $tipodoc,
        string $numdoc,
        string $any_anyaca,
        string $idioma_formulario,
        ?string $referencia = null
    ): self
    {
        $self = new self();
        $self->tipodoc           = $tipodoc;
        $self->numdoc            = $numdoc;
        $self->any_anyaca        = $any_anyaca;
        $self->idioma_formulario = $idioma_formulario;
        $self->referencia        = $referencia ?? GeneradorReferencias::generate();
        return $self;
    }

    public static function create(
        ?string $codnum,
        ?string $falta,
        ?string $fmodif,
        ?string $referencia,
        ?string $tipodoc,
        ?string $numdoc,
        ?string $nombre,
        ?string $apellidos,
        ?string $sexo,
        ?string $datnacto,
        ?string $pai_nacional,
        ?string $ocupacion,
        ?string $pai_dom,
        ?string $domdom,
        ?string $prvdom,
        ?string $cpodom,
        ?string $pre_telefono,
        ?string $telefono,
        ?string $pre_movil,
        ?string $movil,
        ?string $email,
        ?string $nivel_espanol,
        ?string $justi_estudio,
        ?string $tiempo_estudio,
        ?string $como_conoce,
        ?string $aloj_check,
        ?string $aloj_tipo,
        ?string $aloj_fini,
        ?string $aloj_ffin,
        ?string $aloj_familia,
        ?string $aloj_no_check,
        ?string $metodo_pago,
        ?string $acepto_condiciones,
        ?string $consiento_imagen,
        ?string $tipo_codnum,
        ?string $curso_codnum,
        ?string $curso_codalf,
        ?string $any_anyaca,
        ?string $otra_fecha,
        ?string $otra_fini,
        ?string $otra_ffin,
        ?string $id_estado,
        ?string $observaciones,
        ?string $motivos_denegacion
    ): self {
        $self = new self();

        // Identificación y fechas
        $self->codnum = $codnum;
        $self->falta = $falta ? \DateTime::createFromFormat('d/m/y', $falta) : null;
        $self->fmodif = $fmodif ? \DateTime::createFromFormat('d/m/y', $fmodif) : null;
        $self->referencia = $referencia;
        $self->tipodoc = $tipodoc;
        $self->numdoc = $numdoc;

        // Datos personales
        $self->nombre = $nombre;
        $self->apellidos = $apellidos;
        $self->sexo = $sexo;

        // Nacimiento
        $self->datnacto = $datnacto ? \DateTime::createFromFormat('d/m/y', $datnacto) : null;
        $self->pai_nacional = $pai_nacional;

        // Profesión
        $self->ocupacion = $ocupacion;

        // Domicilio
        $self->pai_dom = $pai_dom;
        $self->domdom = $domdom;
        $self->prvdom = $prvdom;
        $self->cpodom = $cpodom;

        // Teléfonos
        $self->pre_telefono = $pre_telefono;
        $self->telefono = $telefono;
        $self->pre_movil = $pre_movil;
        $self->movil = $movil;

        // Email
        $self->email = $email;

        // Información adicional
        $self->nivel_espanol = $nivel_espanol;
        $self->justi_estudio = $justi_estudio;
        $self->tiempo_estudio = $tiempo_estudio;
        $self->como_conoce = $como_conoce;

        // Alojamiento
        $self->aloj_check = $aloj_check;
        $self->aloj_tipo = $aloj_tipo;
        $self->aloj_fini = $aloj_fini ? \DateTime::createFromFormat('d/m/y', $aloj_fini) : null;
        $self->aloj_ffin = $aloj_ffin ? \DateTime::createFromFormat('d/m/y', $aloj_ffin) : null;
        $self->aloj_familia = $aloj_familia;
        $self->aloj_no_check = $aloj_no_check;

        // Pagos
        $self->metodo_pago = $metodo_pago;
        $self->acepto_condiciones = $acepto_condiciones;
        $self->consiento_imagen = $consiento_imagen;

        // Curso
        $self->tipo_codnum = $tipo_codnum;
        $self->curso_codnum = $curso_codnum;
        $self->curso_codalf = $curso_codalf;
        $self->any_anyaca = $any_anyaca;
        $self->otra_fecha = $otra_fecha;
        $self->otra_fini = $otra_fini ? \DateTime::createFromFormat('d/m/y', $otra_fini) : null;
        $self->otra_ffin = $otra_ffin ? \DateTime::createFromFormat('d/m/y', $otra_ffin) : null;

        // Estado
        $self->id_estado = $id_estado;
        $self->observaciones = $observaciones;
        $self->motivos_denegacion = $motivos_denegacion;

        return $self;
    }

    // -------------------
    // Setters agrupados
    // -------------------

    public function setDatosPersonales(
        ?string $nombre, ?string $apellidos, ?string $sexo, ?string $datnacto, ?string $pai_nacional,
        ?string $ocupacion, ?string $domdom, ?string $pai_dom, ?string $prvdom,
        ?string $cpodom, ?string $pre_telefono, ?string $telefono, ?string $pre_movil,
        ?string $movil, ?string $email, ?string $nivel_espanol, ?string $justi_estudio,
        ?string $tiempo_estudio, ?string $como_conoce
    ): void {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->sexo = $sexo;
        $this->datnacto = $datnacto ? new \DateTime($datnacto) : null;
        $this->pai_nacional = $pai_nacional;
        $this->ocupacion = $ocupacion;
        $this->domdom = $domdom;
        $this->pai_dom = $pai_dom;
        $this->prvdom = $prvdom;
        $this->cpodom = $cpodom;
        $this->pre_telefono = $pre_telefono;
        $this->telefono = $telefono;
        $this->pre_movil = $pre_movil;
        $this->movil = $movil;
        $this->email = $email;
        $this->nivel_espanol = $nivel_espanol;
        $this->justi_estudio = $justi_estudio;
        $this->tiempo_estudio = $tiempo_estudio;
        $this->como_conoce = $como_conoce;
    }

    public function setDatosFromPersona(
        ?string $tipodoc, ?string $numdoc, ?string $nombre, ?string $apellidos,
        ?string $sexo, ?string $datnacto, ?string $pai_nacional, ?string $pai_dom,
        ?string $domdom, ?string $cpodom, ?string $prvdom, ?string $email, ?string $telefono,
        ?string $movil
    ): void {
        $this->tipodoc = $tipodoc;
        $this->numdoc = $numdoc;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->sexo = $sexo;
        $this->datnacto = $datnacto ? \DateTime::createFromFormat('d/m/Y', $datnacto) : null;
        $this->pai_nacional = $pai_nacional;
        $this->pai_dom = $pai_dom;
        $this->domdom = $domdom;
        $this->cpodom = $cpodom;
        $this->prvdom = $prvdom;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->movil = $movil;
    }

    public function setAlojamiento(
        ?string $aloj_check, ?string $aloj_tipo, ?string $aloj_fini,
        ?string $aloj_ffin, ?string $aloj_familia, ?string $aloj_no_check
    ): void {
        $this->aloj_check = $aloj_check;
        $this->aloj_tipo = $aloj_tipo;
        $this->aloj_fini = $aloj_fini ? new \DateTime($aloj_fini) : null;
        $this->aloj_ffin = $aloj_ffin ? new \DateTime($aloj_ffin) : null;
        $this->aloj_familia = $aloj_familia;
        $this->aloj_no_check = $aloj_no_check;
    }

    public function setCursoData(?string $tipo_curso, ?object $curso, ?string $tipo_codnum, ?string $curso_codnum, ?string $any_anyaca): void
    {
        $this->tipo_curso = $tipo_curso;
        $this->curso = $curso;
        $this->tipo_codnum = $tipo_codnum;
        $this->curso_codnum = $curso_codnum;
        $this->any_anyaca = $any_anyaca;
    }

    public function setDocDni(?Documentacion $doc_dni): void
    {
        $this->doc_dni = $doc_dni;
    }

    public function setDocAutorizacion(?Documentacion $doc_autorizacion): void
    {
        $this->doc_autorizacion = $doc_autorizacion;
    }

    public function setTipoCurso(?string $tipo_curso): void
    {
        $this->tipo_curso = $tipo_curso;
    }

    public function setCurso(?object $curso): void
    {
        $this->curso = $curso;
    }

    public function setDocumentos(array $documentos): void
    {
        $this->documentos = $documentos;
    }

    public function setMetodoPago(?string $metodo_pago): void
    {
        $this->metodo_pago = $metodo_pago;
    }

    public function setAceptoCondiciones(?string $acepto_condiciones): void
    {
        $this->acepto_condiciones = $acepto_condiciones;
    }

    public function setAceptoPolitica(?string $acepto_politica): void
    {
        $this->acepto_politica = $acepto_politica;
    }

    public function setConsientoImagen(?string $consiento_imagen): void
    {
        $this->consiento_imagen = $consiento_imagen;
    }

    public function setIdiomaFormulario(?string $idioma_formulario): void
    {
        $this->idioma_formulario = $idioma_formulario;
    }

    public function setIdEstado(?string $id_estado): void
    {
        $this->id_estado = $id_estado;
    }

    public function setTipoCodnum(?string $tipo_codnum): void
    {
        $this->tipo_codnum = $tipo_codnum;
    }

    public function setCursoCodnum(?string $curso_codnum): void
    {
        $this->curso_codnum = $curso_codnum;
    }

    public function setCursoCodalf(?string $curso_codalf) : void
    {
        $this->curso_codalf = $curso_codalf;
    }

    public function setAlojamientoData(?object $alojamiento): void
    {
        $this->alojamiento = $alojamiento;
    }

    // -------------------
    // Getters agrupados
    // -------------------
    public function getTipoCurso() { return $this->tipo_curso; }
    public function getCurso(): ?object { return $this->curso; }
    public function getDocDni(): ?Documentacion { return $this->doc_dni; }
    public function getDocAutorizacion(): ?Documentacion { return $this->doc_autorizacion; }

    public function getCodnum(): ?string { return $this->codnum; }
    public function getNombre(): ?string { return $this->nombre; }
    public function getApellidos(): ?string { return $this->apellidos; }
    public function getSexo(): ?string { return $this->sexo; }
    public function getDatnacto(): ?\DateTime {  return $this->datnacto; }
    public function getEmail(): ?string { return $this->email; }
    public function getAlojCheck(): ?string { return $this->aloj_check; }
    public function getAlojTipo(): ?string { return $this->aloj_tipo; }
    public function getAlojFamilia(): ?string { return $this->aloj_familia; }
    public function getAlojFini(): ?\DateTime { return $this->aloj_fini; }
    public function getAlojFfin(): ?\DateTime { return $this->aloj_ffin; }
    public function getAlojNoCheck(): ?string { return $this->aloj_no_check; }
    public function getAlojamiento(): ?object { return $this->alojamiento; }
    public function getCursoCodalf(): ?string { return $this->curso_codalf; }
    public function getTipoCodnum(): ?string { return $this->tipo_codnum; }
    public function getCursoCodnum(): ?string { return $this->curso_codnum; }
    public function getAnyAnyaca(): ?string { return $this->any_anyaca; }
    public function getAceptoCondiciones(): ?string { return $this->acepto_condiciones; }
    public function getAceptoPolitica(): ?string { return $this->acepto_politica; }
    public function getConsientoImagen(): ?string { return $this->consiento_imagen; }
    public function getMetodoPago(): ?string { return $this->metodo_pago; }
    public function getDocumentos(): array { return $this->documentos; }
    public function getIdEstado(): ?string { return $this->id_estado; }
    public function getObservaciones(): ?string { return $this->observaciones; }
    public function getMotivosDenegacion(): ?string { return $this->motivos_denegacion; }
    public function getPaiNacional(): ?string { return $this->pai_nacional; }
    public function getPaiDom(): ?string { return $this->pai_dom; }
    public function getDomdom(): ?string { return $this->domdom; }
    public function getPreTelefono(): ?string { return $this->pre_telefono; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function getPreMovil(): ?string { return $this->pre_movil; }
    public function getMovil(): ?string { return $this->movil; }
    public function getOcupacion(): ?string { return $this->ocupacion; }
    public function getPrvdom(): ?string { return $this->prvdom; }
    public function getCpodom(): ?string { return $this->cpodom; }
    public function getNivelEspanol(): ?string { return $this->nivel_espanol; }
    public function getJustiEstudio(): ?string { return $this->justi_estudio; }
    public function getTiempoEstudio(): ?string { return $this->tiempo_estudio; }
    public function getComoConoce(): ?string { return $this->como_conoce; }
    public function getOtraFecha(): ?string { return $this->otra_fecha; }
    public function getOtraFini(): ?\DateTime { return $this->otra_fini;  }
    public function getOtraFfin(): ?\DateTime { return $this->otra_ffin; }
    public function getTipodoc(): ?string { return $this->tipodoc; }
    public function getNumdoc(): ?string { return $this->numdoc; }
    public function getReferencia(): ?string { return $this->referencia; }
    public function getFalta(): ?\DateTime { return $this->falta; }
    public function getFmodif(): ?\DateTime { return $this->fmodif ; }
    public function getNombreCompletos(): ?string
    {
        return $this->nombre && $this->apellidos ? $this->nombre . ' ' . $this->apellidos : null;
    }

    public function getEmailConfirmacion(): ?string
    {
        return $this->datosPersonalesCompletado() ? $this->email : '';
    }

    public function getEdad(): ?int
    {
        return $this->calcularEdad();
    }

    public function getOtraFiniFormatted(): ?string
    {
        return $this->otra_fini ? $this->otra_fini->format('d/m/Y') : null;
    }

    public function getOtraFfinFormatted(): ?string
    {
        return $this->otra_ffin ? $this->otra_ffin->format('d/m/Y') : null;
    }

    public function getAlojFiniFormatted(): ?string
    {
        return $this->aloj_fini ? $this->aloj_fini->format('d/m/Y') : null;
    }

    public function getAlojFfinFormatted(): ?string
    {
        return $this->aloj_ffin ? $this->aloj_ffin->format('d/m/Y') : null;
    }

    public function getDatnactoFormatted(): ?string
    {
        return $this->datnacto ? $this->datnacto->format('d/m/Y') : null;
    }

    public function getFaltaFormatted(): ?string
    {
        return $this->falta ? $this->falta->format('d/m/Y') : null;
    }

    public function getFmodifFormatted(): ?string
    {
        return $this->fmodif ? $this->fmodif->format('d/m/Y') : null;
    }

    public function getIdiomaFormulario(): string
    {
        return $this->idioma_formulario ?? 'en';
    }

    // -------------------
    // Métodos de negocio
    // -------------------
    public function setOtraFechaCurso(?string $otra_fini, ?string $otra_ffin): void
    {
        $this->otra_fecha = 'S';
        $this->otra_fini  = $otra_fini ? new \DateTime($otra_fini) : null;
        $this->otra_ffin  = $otra_ffin ? new \DateTime($otra_ffin) : null;
    }

    public function calcularEdad(): int
    {
        if (!$this->datnacto)
        {
            return 0;
        }
        return (new \DateTime())->diff($this->datnacto)->y;
    }

    public function esMenorEdad(): bool
    {
        return $this->datnacto !== null && $this->calcularEdad() < 18;
    }

    public function resetCurso(): void
    {
        $this->curso_codnum = null;
        $this->curso_codalf = null;
    }

    public function resetOtraFecha(): void
    {
        $this->otra_fecha = null;
        $this->otra_fini = null;
        $this->otra_ffin = null;
    }

    public function resetDatosAlojamiento(): void
    {
        $this->aloj_check = null;
        $this->aloj_tipo = null;
        $this->aloj_fini = null;
        $this->aloj_ffin = null;
        $this->aloj_familia = null;
        $this->aloj_no_check = null;
    }

    public function tipoCursoCompletado(): bool
    {
        return $this->tipo_codnum != null;
    }

    public function cursoCompletado(): bool
    {
        return (($this->tipo_codnum && $this->curso_codnum) || $this->otra_fecha);
    }

    public function datosPersonalesCompletado(): bool
    {
        $required = [
            $this->nombre,
            $this->apellidos,
            $this->sexo,
            $this->datnacto,
            $this->pai_nacional,
            $this->domdom,
            $this->pai_dom,
            $this->prvdom,
            $this->cpodom,
            $this->movil,
            $this->email,
            $this->nivel_espanol,
            $this->justi_estudio,
            $this->tiempo_estudio,
            $this->como_conoce,
        ];

        foreach ($required as $value) {
            if (!$this->hasValue($value)) {
                return false;
            }
        }

        return true;

    }

    public function alojamientoCompletado(): bool
    {
        if ($this->aloj_check === 'S')
        {
            return $this->aloj_fini && $this->aloj_ffin ? true : false;
        }
        return $this->aloj_no_check === 'S';
    }

    public function documentacionCompletado(): bool
    {
        return $this->hasValue($this->metodo_pago);
    }

    public function registroCompletado(): bool
    {
        return
            $this->tipoCursoCompletado() &&
            $this->cursoCompletado() &&
            $this->alojamientoCompletado() &&
            $this->datosPersonalesCompletado() &&
            $this->documentacionCompletado();
    }

    private function hasValue($value): bool
    {
        if ($value instanceof \DateTimeInterface) {
            return true;
        }

        return $value !== null && $value !== '';
    }
}
