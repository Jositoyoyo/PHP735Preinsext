<?php

namespace Backoffice\Presentation\Form\Tasa;

use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\TasaFormChoicesRepositoryInterface;

class TasaFormType extends MyFormType
{

    /** @var FormFactoryInterface */ 
    private $formFactory;
    /** @var TasaFormChoicesRepositoryInterface */
    private $choices;

    public function __construct(FormFactoryInterface $formFactory, TasaFormChoicesRepositoryInterface $choices)
    {
        $this->formFactory = $formFactory;
        $this->choices = $choices;
    }
    
    public function createForm($data = null, array $options = []): void
    {
        $preserveExisting = $options['preserve_existing'] ?? false;
        unset($options['preserve_existing']);
        $codes = $this->toChoices($this->choices->findCourseCodes());
        $years = $this->toChoices($this->choices->findAcademicYears());
        if ($preserveExisting && $data !== null) {
            $code = trim((string) $data->cursoCodigo);
            if ($code !== '') {
                $codes[$code] = $code;
            }
            $year = trim((string) $data->anyoAcademico);
            if ($year !== '') {
                $years[$year] = $year;
            }
        }
        $options['course_codes'] = $codes;
        $options['academic_years'] = $years;
        $this->form = $this->formFactory->create(
            TasaFormFactory::class,
            $data,
            $options
        );
    }

    private function toChoices(array $values): array
    {
        $choices = [];
        foreach ($values as $value) {
            $value = trim((string) $value);
            if ($value !== '') {
                $choices[$value] = $value;
            }
        }
        return $choices;
    }
   
}
