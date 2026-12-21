<?php

namespace Backoffice\Presentation\Form\Curso;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class CursoListFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;
    /** @var UimpRepositoryInterface */
    private $uimp;
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;
    /** @var RequestStack */
    private $requestStack;

    public function __construct(FormFactoryInterface $formFactory, UimpRepositoryInterface $uimp, TipoCursoRepositoryInterface $tiposCurso, RequestStack $requestStack)
    {
        $this->formFactory = $formFactory;
        $this->uimp = $uimp;
        $this->tiposCurso = $tiposCurso;
        $this->requestStack = $requestStack;
    }

    public function createForm($data = null): void
    {
        if (!$data instanceof CursoListCriteria) {
            throw new \InvalidArgumentException('Expected course list criteria.');
        }
        $request = $this->requestStack->getCurrentRequest();
        $english = $request && strpos($request->getLocale(), 'en') === 0;
        $language = $english ? 'descen' : 'desces';
        $types = [];
        foreach ($this->tiposCurso->findAll() as $type) {
            if ($type->getAnyAnyaca() !== $data->getAnyoAcademico()) {
                continue;
            }
            $code = trim((string) $type->getCodnum());
            if ($code !== '') {
                $name = $english ? $type->getNomen() : $type->getNomes();
                $types[$code] = trim((string) $name) ?: $code;
            }
        }
        $weeks = [];
        foreach ($this->uimp->findAllSemanasIncludingInactive() as $week) {
            $weeks[(string) $week->numero] = trim((string) $week->$language) ?: (string) $week->numero;
        }
        $months = [];
        foreach ($this->uimp->findAllMeses() as $month) {
            $months[(string) $month->mes] = trim((string) $month->$language) ?: (string) $month->mes;
        }
        $this->includeSelected($types, $data, 'tipo_curso');
        $this->includeSelected($weeks, $data, 'semanas');
        $this->includeSelected($months, $data, 'mes');

        $values = $data->getFilters();
        foreach (['fecha_inicio', 'fecha_fin'] as $field) {
            if ($values[$field] === '') {
                $values[$field] = null;
            }
        }
        $this->form = $this->formFactory->create(CursoListFormFactory::class, $values, [
            'tipos' => $types, 'semanas' => $weeks, 'meses' => $months,
        ]);
        
    }

    private function includeSelected(array &$choices, CursoListCriteria $criteria, string $field): void
    {
        $value = $criteria->get($field);
        if ($value !== '' && !isset($choices[$value])) {
            $choices[$value] = $value;
        }
    }
}
