<?php

namespace Backoffice\Presentation\Form\Curso;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Centro\CentroRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;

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
    /** @var UimpRepositoryInterface */
    private $uimp;
    /** @var RequestStack */
    private $requestStack;

    public function __construct(
        FormFactoryInterface $formFactory,
        PeriodoRepositoryInterface $periodos,
        TipoCursoRepositoryInterface $tiposCurso,
        CentroRepositoryInterface $centros,
        UimpRepositoryInterface $uimp,
        RequestStack $requestStack
    ) {
        $this->formFactory = $formFactory;
        $this->periodos = $periodos;
        $this->tiposCurso = $tiposCurso;
        $this->centros = $centros;
        $this->uimp = $uimp;
        $this->requestStack = $requestStack;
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
            $codigo = trim((string) $tipo->getCodnum());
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
        $tipoActual = trim((string) ($data['tipo_codnum'] ?? ''));
        if ($tipoActual !== '' && !array_key_exists($tipoActual, $tipos)) {
            $tipos[$tipoActual] = $tipoActual;
            foreach ($this->tiposCurso->findAll() as $tipo) {
                if ((string) $tipo->getCodnum() === $tipoActual && $tipo->getAnyAnyaca() === $anyoActual) {
                    $nombre = trim((string) $tipo->getNomes());
                    $tipos[$tipoActual] = $nombre !== '' ? $nombre : $tipoActual;
                    break;
                }
            }
        }
        $centroActual = trim((string) ($data['centro'] ?? ''));
        if ($centroActual !== '' && !array_key_exists($centroActual, $centros)) {
            $centros[$centroActual] = $centroActual;
        }

        $request = $this->requestStack->getCurrentRequest();
        $language = $request && strpos($request->getLocale(), 'en') === 0 ? 'descen' : 'desces';
        $meses = [];
        foreach ($this->uimp->findAllMeses() as $mes) {
            $meses[(string) $mes->mes] = trim((string) $mes->$language) ?: (string) $mes->mes;
        }
        $semanas = [];
        foreach ($this->uimp->findAllSemanas() as $semana) {
            $semanas[(string) $semana->numero] = trim((string) $semana->$language) ?: (string) $semana->numero;
        }
        $semanasActivas = array_map('strval', array_keys($semanas));
        $mesActual = trim((string) ($data['mes'] ?? ''));
        if ($mesActual !== '' && !array_key_exists($mesActual, $meses)) {
            $meses[$mesActual] = $mesActual;
        }
        $semanaActual = trim((string) ($data['num_semanas'] ?? ''));
        if ($semanaActual !== '' && !array_key_exists($semanaActual, $semanas)) {
            $semanas[$semanaActual] = $semanaActual;
        }

        $this->form = $this->formFactory->create(CursoFormFactory::class, $data, [
            'anyos' => $anyos,
            'tipos' => $tipos,
            'centros' => $centros,
            'meses' => $meses,
            'semanas' => $semanas,
            'semanas_activas' => $semanasActivas,
        ]);
    }
}
