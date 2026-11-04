<?php

namespace Tests\Backoffice\Unit\Infrastructure\Document;

use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Backoffice\Infrastructure\Document\TwigPresupuestoPdfHtmlRenderer;
use PHPUnit\Framework\TestCase;
use Twig\Environment;

class TwigPresupuestoPdfHtmlRendererTest extends TestCase
{
    public function testRendersPdfViewWithEmbeddedLocalResources(): void
    {
        $viewData = $this->viewData();
        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())
            ->method('render')
            ->with(
                '@backoffice/pages/presupuesto/preview/index.html.twig',
                self::callback(static function (array $context) use ($viewData): bool {
                    return $context['presupuesto'] === $viewData
                        && strpos($context['wordmarkDataUri'], 'data:image/jpeg;base64,') === 0
                        && strpos($context['symbolDataUri'], 'data:image/jpeg;base64,') === 0;
                })
            )
            ->willReturn('<!doctype html><html><body>Preview</body></html>');
        $renderer = new TwigPresupuestoPdfHtmlRenderer(
            $twig,
            $this->asset('uimp-wordmark.jpg'),
            $this->asset('uimp-symbol.jpg')
        );

        self::assertStringContainsString('Preview', $renderer->render($viewData));
    }

    public function testRejectsMissingLocalResource(): void
    {
        $renderer = new TwigPresupuestoPdfHtmlRenderer(
            $this->createMock(Environment::class),
            __DIR__ . '/missing.png',
            $this->asset('uimp-symbol.jpg')
        );

        $this->expectException(\RuntimeException::class);
        $renderer->render($this->viewData());
    }

    private function viewData(): PresupuestoPdfViewData
    {
        return new PresupuestoPdfViewData(
            'PREVIEW',
            '1',
            'es',
            new \DateTimeImmutable('2026-08-07'),
            '2026-27',
            'Student',
            ['Street'],
            'C001',
            'Course',
            'Course type',
            [],
            '10.00',
            'EUR'
        );
    }

    private function asset(string $name): string
    {
        return __DIR__ . '/../../../../../backoffice/wwwroot/img/presupuesto/' . $name;
    }
}
