<?php

namespace Backoffice\Presentation\Form\Panel;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Base\Shared\Presentation\Form\FormOptionsMapper;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;

class PanelFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;

     /** @var PeriodoRepositoryInterface */
    private $periodos;

    public function __construct(FormFactoryInterface $formFactory, PeriodoRepositoryInterface $periodos)
    {
        $this->formFactory = $formFactory;
        $this->periodos = $periodos;
    }

    public function createForm($data = null): void
    {
        $this->form = $this->formFactory->create(PanelFormFactory::class, [
            'periodo_codnum' => $data['seleccionado'] ?? null,
        ], [
            'periodos' => FormOptionsMapper::map(
                $data['periodos'] ?? $this->periodos->findAll(),
                static function (Periodo $periodo): int {
                    return $periodo->getCodnum();
                },
                static function (Periodo $periodo): string {
                    return $periodo->getAnyoAcademico() . ' - ' . $periodo->getDescripcion();
                }
            ),
        ]);
    }
}
