<?php

namespace Tests\Backoffice\Unit\Infrastructure\Document;

use Backoffice\Application\ReadModel\Recibo\CartaConfirmacionMatriculaViewData;
use Backoffice\Infrastructure\Document\TwigCartaConfirmacionMatriculaHtmlRenderer;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

class TwigCartaConfirmacionMatriculaHtmlRendererTest extends TestCase
{
    public function testEscapesExternalValues(): void
    {
        $twig = new Environment(
            new ArrayLoader([
                '@backoffice/pages/recibo/carta/index.html.twig' => '{{ carta.studentName }} {{ wordmarkDataUri }} {{ symbolDataUri }} {{ campusDataUri }} {{ residenceDataUri }}',
            ]),
            ['autoescape' => 'html']
        );
        $data = new CartaConfirmacionMatriculaViewData([
            'issuedOn' => new \DateTimeImmutable(),
            'solicitudId' => '19',
            'studentName' => '<script>',
            'courseName' => 'Course',
            'courseStart' => new \DateTimeImmutable('2026-07-01'),
            'courseEnd' => new \DateTimeImmutable('2026-07-15'),
            'receiptReference' => 'R1',
            'locale' => 'en',
            'salutation' => 'neutral',
        ]);
        $image = __DIR__ . '/../../../../../backoffice/wwwroot/img/carta-confirmacion/uimp-wordmark.jpg';
        $renderer = new TwigCartaConfirmacionMatriculaHtmlRenderer(
            $twig,
            $image,
            $image,
            $image,
            $image
        );
        $html = $renderer->render($data);

        self::assertStringContainsString('&lt;script&gt;', $html);
        self::assertSame(4, substr_count($html, 'data:image/jpeg;base64,'));
    }
}
