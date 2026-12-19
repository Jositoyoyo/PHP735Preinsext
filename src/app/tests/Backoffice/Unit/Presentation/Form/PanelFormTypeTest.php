<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Presentation\Form\Panel\PanelFormFactory;
use Backoffice\Presentation\Form\Panel\PanelFormType;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

class PanelFormTypeTest extends TestCase
{
    public function testMapsPeriodsUsingTheirPublicAccessors(): void
    {
        $periodo = new Periodo(
            123,
            'Periodo abierto',
            new \DateTimeImmutable('2026-01-01'),
            new \DateTimeImmutable('2026-12-31'),
            '2026',
            true
        );

        $periodos = $this->createMock(PeriodoRepositoryInterface::class);
        $periodos->expects(self::never())
            ->method('findAll')
            ;

        $form = $this->createMock(FormInterface::class);
        $formFactory = $this->createMock(FormFactoryInterface::class);
        $formFactory->expects(self::once())
            ->method('create')
            ->with(
                PanelFormFactory::class,
                ['periodo_codnum' => 123],
                ['periodos' => ['2026 - Periodo abierto' => 123]]
            )
            ->willReturn($form);

        $formType = new PanelFormType($formFactory, $periodos);
        $formType->createForm(['seleccionado' => 123, 'periodos' => [$periodo]]);
    }
}
