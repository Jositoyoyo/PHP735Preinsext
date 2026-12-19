<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Presupuesto\Get\GetPresupuestoUseCase;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoDetailReadModel;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoDetailController;
use Base\Shared\Application\Result\Result;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoDetailControllerTest extends TestCase
{
    public function testLoadsSelectableRatesForDraft(): void
    {
        $get = $this->createMock(GetPresupuestoUseCase::class);
        $detail = $this->createMock(PresupuestoDetailReadModel::class);
        $detail->method('getBudget')->willReturn($this->createMock(Presupuesto::class));
        $detail->method('getSolicitudDetail')->willReturn($this->createMock(SolicitudDetailReadModel::class));
        $get->method('execute')->willReturn(Result::ok($detail));
        $rate = new SelectablePresupuestoTasaReadModel(7, 'MATRICULA', 'Course', '10.00');
        $detail->method('getTasas')->willReturn([$rate]);
        $detail->method('getRateById')->willReturn(['7' => $rate]);
        $controller = new class($get) extends PresupuestoDetailController {
            /** @var array */
            public $renderData = [];
            public function render(
                string $template,
                array $data = [],
                int $status = Response::HTTP_OK,
                array $headers = []
            ): Response {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };

        $request = new Request();
        $request->attributes->set('id', '1');
        $controller($request);

        self::assertSame([$rate], $controller->renderData['tasasSeleccionables']);
        self::assertSame($rate, $controller->renderData['tasaPorId']['7']);
    }
}
