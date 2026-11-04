<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudNuevaActionUseCaseTest extends TestCase
{
    public function testRejectsMissingIdentityWithoutQueryingOrCreatingSolicitud(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::never())->method('findOneUltimaNoBorradorByTipoDocNumDoc');
        $repository->expects(self::never())->method('findBorradorByTipoDocNumDoc');
        $repository->expects(self::never())->method('nuevaSolicitud');

        $result = (new SolicitudNuevaActionUseCase($repository))->handle(
            new SolicitudNuevaCommand('', '', '2026')
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.usuario_no_encontrado', $result->getMessage());
    }

    public function testDeletesOldDraftsAndCreatesSolicitudWithPreviousReference(): void
    {
        $previous = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2025', 'es', 'REF-OLD');
        $draftA = $this->draftWithId('D1');
        $draftB = $this->draftWithId('D2');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findOneUltimaNoBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678Z')
            ->willReturn($previous);
        $repository->expects(self::once())
            ->method('findBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678Z')
            ->willReturn([$draftA, $draftB]);
        $repository->expects(self::exactly(2))
            ->method('borrarSolicitud')
            ->withConsecutive(['D1'], ['D2']);
        $repository->expects(self::once())
            ->method('nuevaSolicitud')
            ->with(self::callback(function (Solicitud $solicitud): bool {
                self::assertSame('NIF', $solicitud->getTipodoc());
                self::assertSame('12345678Z', $solicitud->getNumdoc());
                self::assertSame('2026', $solicitud->getAnyAnyaca());
                self::assertSame('es', $solicitud->getIdiomaFormulario());
                self::assertSame('REF-OLD', $solicitud->getReferencia());

                return true;
            }))
            ->willReturn('NEW');

        $result = (new SolicitudNuevaActionUseCase($repository))->handle(
            new SolicitudNuevaCommand('NIF', '12345678Z', '2026', 'es')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame('NEW', $result->getData());
    }

    private function draftWithId(string $id): Solicitud
    {
        return Solicitud::create(
            $id, null, null, 'REF-OLD', 'NIF', '12345678Z', null, null, null, null,
            null, null, null, null, null, null, null, null, null, null, null, null,
            null, null, null, null, null, null, null, null, null, null, null, null,
            null, null, '2026', null, null, null, 'B', null, null, null
        );
    }
}
