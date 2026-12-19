<?php

namespace Backoffice\Application\UseCase\TipoCurso\Create;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Application\UseCase\TipoCurso\TipoCursoValidation;
use Base\Shared\Application\Result\Result;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateTipoCursoUseCase
{
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;

    /** @var ValidatorInterface */
    private $validator;
    /** @var TipoCursoCodeGenerator */
    private $codeGenerator;

    public function __construct(TipoCursoRepositoryInterface $tiposCurso, ValidatorInterface $validator, TipoCursoCodeGenerator $codeGenerator)
    {
        $this->tiposCurso = $tiposCurso;
        $this->validator = $validator;
        $this->codeGenerator = $codeGenerator;
    }

    public function execute(CreateTipoCursoCommand $command): Result
    {
        $command->codalf = null;
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return TipoCursoValidation::invalid($violations);
        }

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $code = $command->tipoCodalf === '51' ? 'CUCE' : $this->codeGenerator->generate();
            if ($code !== 'CUCE' && $this->tiposCurso->findOneByCodalf($code) !== null) {
                continue;
            }
            $tipoCurso = TipoCurso::create(
                null, $code, $command->nomes, $command->nomen, $command->desces,
                $command->descen, $command->activo ? 'S' : 'N', $command->tipoCodalf, $command->anyAnyaca
            );
            try {
                $this->tiposCurso->insert($tipoCurso);
                return Result::ok($tipoCurso);
            } catch (DuplicateTipoCursoException $exception) {
                if ($exception->getField() !== 'codalf') {
                    return TipoCursoValidation::duplicate($exception->getField());
                }
            }
        }
        return Result::badRequest('backoffice.tipos_curso.messages.code_generation_failed');
    }
}
