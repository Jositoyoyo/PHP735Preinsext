<?php

namespace Backoffice\Application\ReadModel\Solicitud;

class SolicitudPresupuestable
{
    /** @var array */
    private $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function getSolicitudId(): string
    {
        return trim((string) $this->data['solicitudId']);
    }
    public function getEstado(): string
    {
        return trim((string) $this->data['estado']);
    }
    public function getAnyoAcademico(): string
    {
        return trim((string) $this->data['anyoAcademico']);
    }
    public function getNombreCompleto(): string
    {
        return trim((string) $this->data['nombreCompleto']);
    }
    public function getEmail(): string
    {
        return trim((string) $this->data['email']);
    }
    public function getIdioma(): string
    {
        return ($this->data['idioma'] ?? 'es') === 'en' ? 'en' : 'es';
    }
    public function getCursoCodigo(): ?string
    {
        return $this->nullable('cursoCodigo');
    }
    public function getCursoNombre(): ?string
    {
        return $this->nullable('cursoNombre');
    }
    public function getCursoNumSemanas(): ?string
    {
        return isset($this->data['cursoNumSemanas']) ? (string) $this->data['cursoNumSemanas'] : null;
    }
    public function getTipoCursoCodigo(): ?string
    {
        return $this->nullable('tipoCursoCodigo');
    }
    public function getFechaInicioCurso(): ?\DateTimeInterface
    {
        return $this->data['fechaInicioCurso'] ?? null;
    }
    public function getFechaFinCurso(): ?\DateTimeInterface
    {
        return $this->data['fechaFinCurso'] ?? null;
    }
    public function getAlojamientoTipo(): ?string
    {
        return $this->nullable('alojamientoTipo');
    }
    public function getFechaEntradaAlojamiento(): ?\DateTimeInterface
    {
        return $this->data['fechaEntradaAlojamiento'] ?? null;
    }
    public function getFechaSalidaAlojamiento(): ?\DateTimeInterface
    {
        return $this->data['fechaSalidaAlojamiento'] ?? null;
    }

    public function toSnapshotArray(): array
    {
        return [
            'solicitudId' => $this->getSolicitudId(),
            'anyoAcademico' => $this->getAnyoAcademico(),
            'destinatarioNombre' => $this->getNombreCompleto(),
            'destinatarioEmail' => $this->getEmail(),
            'idioma' => $this->getIdioma(),
            'cursoCodigo' => $this->getCursoCodigo(),
            'cursoNombre' => $this->getCursoNombre(),
            'tipoCursoCodigo' => $this->getTipoCursoCodigo(),
            'fechaInicioCurso' => $this->getFechaInicioCurso(),
            'fechaFinCurso' => $this->getFechaFinCurso(),
            'alojamientoTipo' => $this->getAlojamientoTipo(),
            'fechaEntradaAlojamiento' => $this->getFechaEntradaAlojamiento(),
            'fechaSalidaAlojamiento' => $this->getFechaSalidaAlojamiento(),
        ];
    }

    private function nullable(string $key): ?string
    {
        $value = trim((string) ($this->data[$key] ?? ''));
        return $value === '' ? null : $value;
    }
}
