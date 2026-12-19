<?php

namespace Backoffice\Presentation\Form\Curso;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Centro\CentroRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;

class CursoFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;
    /** @var PeriodoRepositoryInterface */
    private $periodos;
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;
    /** @var CentroRepositoryInterface */
    private $centros;

    public function __construct(
        FormFactoryInterface $formFactory,
        PeriodoRepositoryInterface $periodos,
        TipoCursoRepositoryInterface $tiposCurso,
        CentroRepositoryInterface $centros
    ) {
        $this->formFactory = $formFactory;
        $this->periodos = $periodos;
        $this->tiposCurso = $tiposCurso;
        $this->centros = $centros;
    }

    public function createForm($data = null): void
    {
        $anyos = [];
        foreach ($this->periodos->findAll() as $periodo) {
            $anyo = trim($periodo->getAnyoAcademico());
            if ($anyo !== '') {
                $anyos[$anyo] = $anyo;
            }
        }
        $tipos = [];
        $anyoActual = trim((string) ($data['any_anyaca'] ?? ''));
        foreach ($this->tiposCurso->findActive() as $tipo) {
            if ($anyoActual !== '' && $tipo->getAnyAnyaca() !== $anyoActual) {
                continue;
            }
            $codigo = trim((string) $tipo->getTipoCodalf());
            if ($codigo !== '') {
                $nombre = trim((string) $tipo->getNomes());
                $tipos[$codigo] = $nombre !== '' ? $nombre : $codigo;
            }
        }
        $centros = [];
        foreach ($this->centros->findAll() as $centro) {
            $codigo = trim($centro->getCodnum());
            if ($codigo !== '') {
                $nombre = trim((string) $centro->getNombre());
                $centros[$codigo] = $nombre !== '' ? $nombre : $codigo;
            }
        }
        // Only values loaded from the existing course can extend the choices.
        if ($anyoActual !== '') {
            $anyos[$anyoActual] = $anyoActual;
        }
        $tipoActual = trim((string) ($data['tipo_codalf'] ?? ''));
        if ($tipoActual !== '' && !array_key_exists($tipoActual, $tipos)) {
            $tipos[$tipoActual] = $tipoActual;
        }
        $centroActual = trim((string) ($data['centro'] ?? ''));
        if ($centroActual !== '' && !array_key_exists($centroActual, $centros)) {
            $centros[$centroActual] = $centroActual;
        }

        $this->form = $this->formFactory->create(CursoFormFactory::class, $data, [
            'anyos' => $anyos,
            'tipos' => $tipos,
            'centros' => $centros,
        ]);
    }
}
