<?php

namespace Preinsext\Application\UseCase\Solicitud\DatosPersonales;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class SolicitudDatosPersonalesCommand
{

    /** @var string */
    private $codnum;
    /** @var string|null */
    private $tipodoc;
    /** @var string|null */
    private $numdoc;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="nombre.required")
     * @Assert\Regex(
     *     pattern="/^[\p{L}\s\-]+$/u",
     *     message="nombre.invalid"
     * )
     */
    private $nombre;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="apellidos.required")
     * @Assert\Regex(
     *     pattern="/^[\p{L}\s\-]+$/u",
     *     message="apellidos.invalid"
     * )
     */
    private $apellidos;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="sexo.required")
     * @Assert\Choice(
     *     choices={"H","D"},
     *     message="sexo.invalid"
     * )
     */
    private $sexo;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="datnacto.required")
     * @Assert\Date(message="datnacto.invalid")
     */
    private $datnacto;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="pai_nacional.required")
     */
    private $pai_nacional;

    /**
     * @var string|null
     *
     * @Assert\Length(max=250, maxMessage="ocupacion.max_length")
     */
    private $ocupacion;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="domdom.required")
     */
    private $domdom;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="pai_dom.required")
     */
    private $pai_dom;

    /** @var string|null */
    private $prvdom;

    /** @var string|null */
    private $cpodom;

    /**
     * @var string|null
     *
     * @Assert\Regex(
     *     pattern="/^[0-9]{2,4}$/",
     *     message="pre_telefono.invalid"
     * )
     */
    private $pre_telefono;

    /**
     * @var string|null
     *
     * @Assert\Regex(
     *     pattern="/^[0-9]{6,10}$/",
     *     message="telefono.invalid"
     * )
     */
    private $telefono;

    /**
     * @var string|null
     *
     * @Assert\Regex(
     *     pattern="/^[0-9]{2,4}$/",
     *     message="pre_movil.invalid"
     * )
     */
    private $pre_movil;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="movil.required")
     * @Assert\Regex(
     *     pattern="/^[0-9]{6,10}$/",
     *     message="movil.invalid"
     * )
     */
    private $movil;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="email.required")
     * @Assert\Email(message="email.invalid")
     */
    private $email;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="email_confirmacion.required")
     * @Assert\Email(message="email_confirmacion.invalid")
     */
    private $email_confirmacion;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="nivel_espanol.required")
     */
    private $nivel_espanol;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="justi_estudio.required")
     */
    private $justi_estudio;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="tiempo_estudio.required")
     */
    private $tiempo_estudio;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="como_conoce.required")
     */
    private $como_conoce;

    public function __construct(array $data = [], string $codnum)
    {
        $this->codnum = $codnum;
        $this->tipodoc = $data['tipodoc'] ?? null;
        $this->numdoc  = $data['numdoc'] ?? null;
        $this->nombre  = $data['nombre'] ?? null;
        $this->apellidos = $data['apellidos'] ?? null;
        $this->sexo    = $data['sexo'] ?? null;
        $this->datnacto = $data['datnacto'] ?? null;
        $this->pai_nacional = $data['pai_nacional'] ?? null;
        $this->ocupacion = $data['ocupacion'] ?? null;
        $this->domdom = $data['domdom'] ?? null;
        $this->pai_dom = $data['pai_dom'] ?? null;
        $this->prvdom = $data['prvdom'] ?? null;
        $this->cpodom = $data['cpodom'] ?? null;
        $this->pre_telefono = $data['pre_telefono'] ?? null;
        $this->telefono = $data['telefono'] ?? null;
        $this->pre_movil = $data['pre_movil'] ?? null;
        $this->movil = $data['movil'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->email_confirmacion = $data['email_confirmacion'] ?? null;
        $this->nivel_espanol = $data['nivel_espanol'] ?? null;
        $this->justi_estudio = $data['justi_estudio'] ?? null;
        $this->tiempo_estudio = $data['tiempo_estudio'] ?? null;
        $this->como_conoce = $data['como_conoce'] ?? null;
    }

    public function getCodnum() { return $this->codnum; }
    public function getTipodoc() { return $this->tipodoc; }
    public function getNumdoc() { return $this->numdoc; }
    public function getNombre() { return $this->nombre; }
    public function getApellidos() { return $this->apellidos; }
    public function getSexo() { return $this->sexo; }
    public function getDatnacto() { return $this->datnacto; }
    public function getPaiNacional() { return $this->pai_nacional; }
    public function getOcupacion() { return $this->ocupacion; }
    public function getDomdom() { return $this->domdom; }
    public function getPaiDom() { return $this->pai_dom; }
    public function getPrvdom() { return $this->prvdom; }
    public function getCpodom() { return $this->cpodom; }
    public function getPreTelefono() { return $this->pre_telefono; }
    public function getTelefono() { return $this->telefono; }
    public function getPreMovil() { return $this->pre_movil; }
    public function getMovil() { return $this->movil; }
    public function getEmail() { return $this->email; }
    public function getEmailConfirmacion() { return $this->email_confirmacion; }
    public function getNivelEspanol() { return $this->nivel_espanol; }
    public function getJustiEstudio() { return $this->justi_estudio; }
    public function getTiempoEstudio() { return $this->tiempo_estudio; }
    public function getComoConoce() { return $this->como_conoce; }

    /**
     * @Assert\Callback
     */
    public function validateDocumento(ExecutionContextInterface $context)
    {
    
        if ($this->datnacto) 
        {
            $today    = new \DateTime();
            $datnacto = new \DateTime($this->datnacto);

            if($datnacto > $today)
            {
                $context->buildViolation("datnacto.invalid_future")->atPath('datnacto')->addViolation();
            }
            
        }

        if (empty($this->pai_dom)) 
        {
             $context->buildViolation("pai_dom.required")->atPath('pai_dom')->addViolation();
             return;
        }

        if(empty($this->prvdom))
        {
            $context->buildViolation("prvdom.required")->atPath('prvdom')->addViolation();
        }

        if($this->email !== $this->email_confirmacion)
        {
            $context->buildViolation("email_confirmacion.invalid")->atPath('email_confirmacion')->addViolation();
        }

    }
  
}
