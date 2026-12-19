<?php

namespace Backoffice\Application\UseCase\Curso\Delete;

use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Psr\Log\LoggerInterface;

class DeleteCursoUseCase
{
    /** @var CursoRepositoryInterface */
    private $cursos;
    /** @var LoggerInterface */
    private $logger;

    public function __construct(CursoRepositoryInterface $cursos, LoggerInterface $logger)
    {
        $this->cursos = $cursos;
        $this->logger = $logger;
    }

    public function execute(DeleteCursoCommand $command): Result
    {
        $curso = $this->cursos->findOneByCodnum($command->getCodnum());
        if ($curso === null) {
            return Result::badRequest('backoffice.cursos.messages.not_found');
        }

        try {
            $this->cursos->delete($curso);
            if ($this->cursos->findOneByCodnum($command->getCodnum()) !== null) {
                $this->logger->error('Course deletion did not remove the record.');
                return Result::badRequest('backoffice.cursos.messages.delete_failed');
            }
        } catch (\Throwable $exception) {
            preg_match_all('/\b(?:ORA|PLS)-\d{5}\b/i', $exception->getMessage(), $matches);
            $this->logger->error('Course deletion failed.', [
                'exception_type' => get_class($exception),
                'database_codes' => array_unique($matches[0]),
            ]);
            return Result::badRequest('backoffice.cursos.messages.delete_failed');
        }

        return Result::ok($curso);
    }
}
