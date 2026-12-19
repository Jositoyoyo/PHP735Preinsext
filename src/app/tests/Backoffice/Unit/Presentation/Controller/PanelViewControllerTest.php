<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Panel\PanelViewUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Presentation\Controller\Panel\PanelViewController;
use Backoffice\Presentation\Form\Panel\PanelFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class PanelViewControllerTest extends TestCase
{
    /** @dataProvider panelCases */
    public function testPanelResolvesSelection(array $periods, ?Periodo $selected, ?string $id, ?string $year, bool $expectedSelection): void
    {
        $useCase = $this->createMock(PanelViewUseCase::class);
        $useCase->method('execute')->willReturn(Result::ok(['periodo' => $selected, 'periodos' => $periods]));
        $form = $this->createMock(FormInterface::class);
        $form->method('createView')->willReturn(new FormView());
        $formType = $this->createMock(PanelFormType::class);
        $formType->expects(self::once())->method('createForm')->with([
            'seleccionado' => $expectedSelection ? $selected->getCodnum() : null,
            'periodos' => $periods,
        ]);
        $formType->method('getForm')->willReturn($form);
        $controller = new class($useCase, $formType) extends PanelViewController {
            /** @var array|null */
            public $data;
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->data = $data;
                return new Response();
            }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSelectedPeriodoCodnum($id);
        $admin->setSelectedPeriodoAnyoAcademico($year);
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $controller();
        self::assertSame(count($periods) > 0, $controller->data['hasPeriodos']);
        self::assertSame($expectedSelection ? $selected : null, $controller->data['periodo']);
        self::assertSame($expectedSelection ? $id : null, $admin->getSelectedPeriodoCodnum());
        self::assertSame($expectedSelection ? $year : null, $admin->getSelectedPeriodoAnyoAcademico());
    }

    public function panelCases(): array
    {
        $period = new Periodo('1', 'Periodo', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-31'), '2026-27', true);
        return [
            'no periods' => [[], null, null, null, false],
            'no selection' => [[$period], null, null, null, false],
            'selected' => [[$period], $period, '1', '2026-27', true],
            'deleted period' => [[$period], null, '2', '2025-26', false],
            'inconsistent session' => [[$period], $period, '1', '', false],
        ];
    }
}
