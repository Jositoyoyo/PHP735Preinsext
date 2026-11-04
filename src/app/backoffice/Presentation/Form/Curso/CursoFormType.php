<?php

namespace Backoffice\Presentation\Form\Curso;

use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;

class CursoFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;

    /** @var UimpRepositoryInterface */
    private $uimpRepository;

    public function __construct(FormFactoryInterface $formFactory, UimpRepositoryInterface $uimpRepository)
    {
        $this->formFactory = $formFactory;
        $this->uimpRepository = $uimpRepository;
    }

    public function createForm($data = null): void
    {
        $this->form = $this->formFactory->create(CursoFormFactory::class, $data, [
            'meses' => $this->buildChoices($this->uimpRepository->findAllMeses(), 'mes'),
            'semanas' => $this->buildChoices($this->uimpRepository->findAllSemanas(), 'numero'),
        ]);
    }

    private function buildChoices(array $rows, string $idField): array
    {
        $choices = [];
        foreach ($rows as $row) {
            $id = (string) $this->value($row, $idField);
            if ($id === '') {
                $id = (string) $this->value($row, 'codnum');
            }

            if ($id === '') {
                continue;
            }

            $label = trim((string) $this->value($row, 'descripcion'));
            if ($label === '') {
                $label = trim((string) $this->value($row, 'desc1'));
            }

            $choices[$label !== '' ? $label : $id] = $id;
        }

        return $choices;
    }

    private function value(object $row, string $field)
    {
        if (isset($row->{$field})) {
            return $row->{$field};
        }

        $upperField = strtoupper($field);
        if (isset($row->{$upperField})) {
            return $row->{$upperField};
        }

        return null;
    }
}
