<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Solicitud;

use Backoffice\Application\UseCase\Solicitud\AssignCurso\AssignSolicitudCursoUseCase;
use Backoffice\Presentation\Controller\Solicitud\SolicitudAssignCursoController;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\Translation\TranslatorInterface;

class SolicitudAssignCursoControllerTest extends TestCase
{
    /** @dataProvider failures */
    public function testMapsAssignmentErrorsToJsonResponses(Result $result, int $status): void
    {
        $useCase = $this->createMock(AssignSolicitudCursoUseCase::class);
        $useCase->method('execute')->willReturn($result);
        $controller = new SolicitudAssignCursoController($useCase);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);

        $response = $controller(new Request([], [], ['codnum' => '12'], [], [], [], '{"cursoCodalf":"ABC"}'));
        $payload = json_decode($response->getContent(), true);

        self::assertSame($status, $response->getStatusCode());
        self::assertFalse($payload['success']);
    }

    public function failures(): array
    {
        return [
            [Result::badRequest('app.solicitudes.form.messages.curso_code_required'), 400],
            [Result::notFound('app.solicitudes.form.messages.curso_not_found'), 404],
            [Result::invalid('app.solicitudes.form.messages.curso_ambiguous'), 409],
        ];
    }
}
