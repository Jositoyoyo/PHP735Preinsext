<?php

namespace Backoffice\Presentation\Form\TipoCurso;

use Base\Shared\Presentation\Form\MyFormType;
use Backoffice\Domain\Repository\TipoCurso\UxxiTipoCursoRepositoryInterface;
use Symfony\Component\Form\FormFactoryInterface;

class TipoCursoFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;
    /** @var UxxiTipoCursoRepositoryInterface */
    private $tiposUxxi;

    public function __construct(FormFactoryInterface $formFactory, UxxiTipoCursoRepositoryInterface $tiposUxxi)
    {
        $this->formFactory = $formFactory;
        $this->tiposUxxi = $tiposUxxi;
    }

    public function createForm($data = null): void
    {
        $tipos = [];
        foreach ($this->tiposUxxi->findAll() as $tipo) {
            $codigo = $tipo->getCodigo();
            $nombre = trim((string) $tipo->getNombreEs());
            $tipos[$codigo] = $nombre !== '' ? $nombre : $codigo;
        }
        $actual = trim((string) ($data['tipo_codalf'] ?? ''));
        if ($actual !== '' && !array_key_exists($actual, $tipos)) {
            $tipos[$actual] = $actual;
        }
        $this->form = $this->formFactory->create(TipoCursoFormFactory::class, $data, ['tipos' => $tipos]);
    }
}
