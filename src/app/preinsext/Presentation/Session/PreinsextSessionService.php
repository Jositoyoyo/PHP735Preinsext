<?php

namespace Preinsext\Presentation\Session;

use Preinsext\Presentation\Session\SessionData;
use Preinsext\Domain\Entity\Persona;
use Preinsext\Domain\Entity\Solicitud;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Preinsext\Presentation\Abstractions\Session\PreinsextSessionServiceInterface;

class PreinsextSessionService implements PreinsextSessionServiceInterface
{

    /** @var SessionInterface */
    private $session;
    /** @var string */
    private $sessionName = 'preinsext';

    public function __construct(SessionInterface $session)
    {
        $this->session = $session;
    }

    /**
     * @return SessionData
     */
    public function getSessionData() : SessionData
    {
        if(!$data = $this->session->get($this->sessionName))
        {
            $data = SessionData::emtpy();
            $this->updateSessionData($data);
        }
        return $data;
    }

    public function iniciarSesion(Persona $persona, ?string $any_anyaca): void
    {
        $sessionData = SessionData::fromPersonaAndAnyaca($persona, $any_anyaca);
        $sessionData->setAcceso(true);
        $this->updateSessionData($sessionData);

        if (!$persona->getReferencia()) 
        {
            $this->setIndentificacion(true);
        }
    }

    public function getIdioma(): string
    {
        return $this->session->get('_locale') ?? 'en';
    }

    public function cerrarSesion(): void
    {
        $this->setAcceso(false);
        $this->session->remove($this->sessionName);
    }

    public function isAcceso(): bool
    {
        return $this->getSessionData()->getAcceso();
    }

    public function isIndentificacion(): bool
    {
        return $this->getSessionData()->getIndentificacion();
    }

    public function getSolCodnum(): ?string
    {
        return $this->getSessionData()->getSolCodnum();
    }

    public function getNombre(): ?string
    {
        return $this->getSessionData()->getNombre();
    }

    public function getApellidos(): ?string
    {
        return $this->getSessionData()->getApellidos();
    }

    public function getEmail(): ?string
    {
        return $this->getSessionData()->getEmail();
    }

    public function getReferencia(): ?string
    {
        return $this->getSessionData()->getReferencia();
    }

    public function getTipodoc(): ?string
    {
        return $this->getSessionData()->getTipodoc();
    }

    public function getNumdoc(): ?string
    {
        return $this->getSessionData()->getNumdoc();
    }

    public function getAnyanyaca(): ?string
    {
        return $this->getSessionData()->getAnyanyaca();
    }

    public function getReferenciaRecordar(): bool
    {
        return $this->getSessionData()->getReferenciaRecordar();
    }

    public function setAcceso(bool $acceso): void
    {
        $data = $this->getSessionData();
        $data->setAcceso($acceso);
        $this->updateSessionData($data);
    }

    public function setIndentificacion(bool $indentificacion): void
    {
        $data = $this->getSessionData();
        $data->setIndentificacion($indentificacion);
        $this->updateSessionData($data);
    }

    public function setSolCodnum(string $solCodnum): void
    {
        $data = $this->getSessionData();
        $data->setSolCodnum($solCodnum);
        $this->updateSessionData($data);
    }

    public function refreshFromSolicitud(Solicitud $solicitud): void
    {
        $data = $this->getSessionData();
        $data->setNombre($solicitud->getNombre());
        $data->setApellidos($solicitud->getApellidos());
        $data->setEmail($solicitud->getEmail());
        $data->setIndentificacion(true);
        $this->updateSessionData($data);
    }

    public function setReferenciaRecordar(bool $referenciaRecordar): void
    {
        $data = $this->getSessionData();
        $data->setReferenciaRecordar($referenciaRecordar);
        $this->updateSessionData($data);
    }

    private function updateSessionData(SessionData $data): void
    {
        $this->session->set($this->sessionName, $data);
    }

}
