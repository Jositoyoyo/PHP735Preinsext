<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\PdfPreview;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Backoffice\Application\Abstractions\Document\PresupuestoPdfHtmlRendererInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory;
use Backoffice\Application\UseCase\Presupuesto\PdfPreview\PreviewPresupuestoPdfUseCase;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoEstado;
use Backoffice\Domain\Entity\Tasa\TasaConceptoPresupuesto;
use PHPUnit\Framework\TestCase;

class PreviewPresupuestoPdfUseCaseTest extends TestCase
{
    public function testRendersDraftWithoutIssuingOrPersistingIt(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::classifiedLine(
                null,
                '1',
                TasaConceptoPresupuesto::MATRICULA,
                'Course',
                '710.00'
            ),
        ]);
        $requestDetails = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $requestDetails->method('findByCodnum')->willReturn(
            PresupuestoTestFactory::detail()
        );
        $renderer = $this->createMock(PresupuestoPdfHtmlRendererInterface::class);
        $renderer->expects(self::once())
            ->method('render')
            ->with(self::callback(static function (PresupuestoPdfViewData $view): bool {
                return $view->getNumero() === 'PREVIEW'
                    && $view->getTotal() === '710.00';
            }))
            ->willReturn('<!doctype html><html><body>Preview</body></html>');
        $useCase = new PreviewPresupuestoPdfUseCase(
            new InMemoryBudgetRepository($budget),
            $requestDetails,
            new PresupuestoPdfViewDataFactory(),
            $renderer
        );

        $result = $useCase->execute('1');

        self::assertTrue($result->isSuccess());
        self::assertStringContainsString('Preview', $result->getData());
        self::assertSame(PresupuestoEstado::BORRADOR, $budget->getEstado());
        self::assertNull($budget->getNumero());
        self::assertNull($budget->getFechaEmision());
    }

    public function testRejectsEmptyDraftWithoutRendering(): void
    {
        $renderer = $this->createMock(PresupuestoPdfHtmlRendererInterface::class);
        $renderer->expects(self::never())->method('render');
        $useCase = new PreviewPresupuestoPdfUseCase(
            new InMemoryBudgetRepository(PresupuestoTestFactory::draft()),
            $this->createMock(SolicitudDetailRepositoryInterface::class),
            new PresupuestoPdfViewDataFactory(),
            $renderer
        );

        $result = $useCase->execute('1');

        self::assertTrue($result->isFailure());
        self::assertSame(
            'backoffice.presupuestos.messages.issue_blocked',
            $result->getMessage()
        );
    }

    public function testReturnsNotFoundForUnknownBudget(): void
    {
        $useCase = new PreviewPresupuestoPdfUseCase(
            new InMemoryBudgetRepository(),
            $this->createMock(SolicitudDetailRepositoryInterface::class),
            new PresupuestoPdfViewDataFactory(),
            $this->createMock(PresupuestoPdfHtmlRendererInterface::class)
        );

        self::assertTrue($useCase->execute('1')->isFailure());
    }
}
