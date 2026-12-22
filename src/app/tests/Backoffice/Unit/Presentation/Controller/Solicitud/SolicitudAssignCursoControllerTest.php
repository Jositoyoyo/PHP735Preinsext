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

        $response = $controller(new Request([], [], ['codnum' => '12'], [], [], [], '{"cursoCodnum":"99"}'));
        $payload = json_decode($response->getContent(), true);

        self::assertSame($status, $response->getStatusCode());
        self::assertFalse($payload['success']);
    }

    public function testPassesSelectedCodnumToUseCase(): void
    {
        $useCase = $this->createMock(AssignSolicitudCursoUseCase::class);
        $useCase->expects(self::once())->method('execute')->with('12', '99')->willReturn(Result::ok());
        $response = (new SolicitudAssignCursoController($useCase))(new Request([], [], ['codnum' => '12'], [], [], [], '{"cursoCodnum":"99"}'));
        self::assertTrue(json_decode($response->getContent(), true)['success']);
    }

    public function testPassesEmptyCodnumToUseCase(): void
    {
        $useCase = $this->createMock(AssignSolicitudCursoUseCase::class);
        $useCase->expects(self::once())->method('execute')->with('12', '')->willReturn(Result::ok());
        $response = (new SolicitudAssignCursoController($useCase))(new Request([], [], ['codnum' => '12'], [], [], [], '{"cursoCodnum":""}'));
        self::assertTrue(json_decode($response->getContent(), true)['success']);
    }

    /** @dataProvider invalidPayloads */
    public function testInvalidJsonDoesNotCauseServerError(string $payload): void
    {
        $useCase = $this->createMock(AssignSolicitudCursoUseCase::class);
        $useCase->expects(self::once())->method('execute')->with('12', null)->willReturn(Result::badRequest('app.solicitudes.form.messages.curso_code_required'));
        $controller = new SolicitudAssignCursoController($useCase);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        self::assertSame(400, $controller(new Request([], [], ['codnum' => '12'], [], [], [], $payload))->getStatusCode());
    }

    public function invalidPayloads(): array { return [['{'], ['{}'], ['{"cursoCodnum":null}'], ['{"cursoCodnum":123}']]; }

    public function failures(): array
    {
        return [
            [Result::badRequest('app.solicitudes.form.messages.curso_code_required'), 400],
            [Result::notFound('app.solicitudes.form.messages.curso_not_found'), 404],
            [Result::invalid('app.solicitudes.form.messages.curso_not_eligible'), 422],
        ];
    }
}
