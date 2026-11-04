<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Backoffice\Presentation\Form\Solicitud\SolicitudListFormFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\Validator\Validation;

class SolicitudFilterFormFactoryTest extends TestCase
{
    public function testAcceptsCursoAndEstadoOptions(): void
    {
        $form = $this->formFactory()->create(
            SolicitudListFormFactory::class,
            new SolicitudListCriteria('2026', null, null, null, null, null, null, 1, 50, '123'),
            [
                'cursos' => ['Curso intensivo' => '123'],
                'estados_pref' => ['Alta' => 'A'],
            ]
        );

        self::assertTrue($form->has('curso_codnum'));
        self::assertSame('123', $form->get('curso_codnum')->getData());
    }

    private function formFactory()
    {
        return Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new SolicitudListFormFactory())
            ->getFormFactory();
    }
}
