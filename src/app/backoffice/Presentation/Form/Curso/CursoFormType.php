<?php

namespace Backoffice\Presentation\Form\Curso;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;

class CursoFormType extends MyFormType
{
    private $formFactory;
    private $periodos;
    private $tiposCurso;

    public function __construct(
        FormFactoryInterface $formFactory,
        PeriodoRepositoryInterface $periodos,
        TipoCursoRepositoryInterface $tiposCurso
    ) {
        $this->formFactory = $formFactory;
        $this->periodos = $periodos;
        $this->tiposCurso = $tiposCurso;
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
        foreach ($this->tiposCurso->findActive() as $tipo) {
            $codigo = trim((string) $tipo->getTipoCodalf());
            if ($codigo !== '') {
                $nombre = trim((string) $tipo->getNomes());
                $tipos[$codigo] = $nombre !== '' ? $nombre : $codigo;
            }
        }
        // Only values loaded from the existing course can extend the choices.
        $anyoActual = trim((string) ($data['any_anyaca'] ?? ''));
        if ($anyoActual !== '') {
            $anyos[$anyoActual] = $anyoActual;
        }
        $tipoActual = trim((string) ($data['tipo_codalf'] ?? ''));
        if ($tipoActual !== '' && !array_key_exists($tipoActual, $tipos)) {
            $tipos[$tipoActual] = $tipoActual;
        }

        $this->form = $this->formFactory->create(CursoFormFactory::class, $data, [
            'anyos' => $anyos,
            'tipos' => $tipos,
        ]);
    }
}
