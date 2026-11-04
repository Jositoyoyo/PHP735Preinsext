<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\Update;

use Backoffice\Application\UseCase\Solicitud\Update\SolicitudUpdateUpdateCommand;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SolicitudUpdateCommandValidationTest extends TestCase
{
    /** @var ValidatorInterface */
    private $validator;

    protected function setUp(): void
    {
        $this->validator = ValidatorFactory::create();
    }

    public function testNormalizesAndAcceptsValidRequest(): void
    {
        $request = SolicitudUpdateUpdateCommand::fromArray(10, ' admin ', [
            'id_estado' => ' ADM ',
            'observaciones' => ' Observacion interna ',
            'motivos_denegacion' => ' Motivo ',
        ]);
        $request->normalize();

        self::assertSame([], $this->messagesFor($request));
        self::assertSame('admin', $request->getUsuario());
        self::assertSame('ADM', $request->getIdEstado());
        self::assertSame('Observacion interna', $request->getObservaciones());
        self::assertSame('Motivo', $request->getMotivosDenegacion());
    }

    public function testValidatesRequiredAndInvalidFields(): void
    {
        $request = SolicitudUpdateUpdateCommand::fromArray(0, 'admin', [
            'id_estado' => ' ',
        ]);
        $request->normalize();

        $messages = $this->messagesFor($request);

        self::assertContains('app.solicitudes.form.messages.invalid_request', $messages);
        self::assertContains('app.solicitudes.form.messages.estado_required', $messages);
    }

    public function testValidatesFieldLengths(): void
    {
        $request = new SolicitudUpdateUpdateCommand(
            10,
            'admin',
            'ESTADO-LARGO',
            str_repeat('a', 4001),
            str_repeat('b', 501)
        );
        $request->normalize();

        $messages = $this->messagesFor($request);

        self::assertContains('app.solicitudes.form.messages.estado_invalid', $messages);
        self::assertContains('app.solicitudes.form.messages.observaciones_too_long', $messages);
        self::assertContains('app.solicitudes.form.messages.motivos_too_long', $messages);
    }

    private function messagesFor(SolicitudUpdateUpdateCommand $request): array
    {
        $messages = [];

        foreach ($this->validator->validate($request) as $violation) {
            /** @var ConstraintViolationInterface $violation */
            $messages[] = $violation->getMessage();
        }

        return $messages;
    }
}
