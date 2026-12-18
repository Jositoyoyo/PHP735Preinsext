<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Domain\Entity\TipoCurso\UxxiTipoCurso;
use Backoffice\Domain\Repository\TipoCurso\UxxiTipoCursoRepositoryInterface;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormFactory;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormType;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Validator\Validation;

class TipoCursoFormTypeTest extends TestCase
{
    public function testChoicesDisplayNamesAndKeepCodesEvenWhenNamesRepeat(): void
    {
        $type = $this->formType();
        $type->createForm(['tipo_codalf' => '48']);
        $view = $type->getForm()->createView()['tipo_codalf'];
        self::assertSame('48', $view->vars['value']);
        self::assertSame(['Español', 'Español', '52'], array_map(static function ($choice) { return $choice->label; }, $view->vars['choices']));
        self::assertSame(['48', '51', '52'], array_map(static function ($choice) { return $choice->value; }, $view->vars['choices']));
    }

    public function testExistingHistoricalCodeCanBeRetained(): void
    {
        $type = $this->formType();
        $type->createForm(['tipo_codalf' => '99']);
        $form = $type->getForm();
        $view = $form->createView()['tipo_codalf'];
        self::assertSame('99', $view->vars['value']);
        self::assertSame('99', $view->vars['choices'][3]->label);
        $form->submit(['codalf' => 'CEFE', 'nomes' => 'Curso', 'tipo_codalf' => '99', 'activo' => '1']);
        self::assertTrue($form->isValid());
        self::assertSame('99', $form->getData()['tipo_codalf']);
        self::assertTrue($form->getData()['activo']);
    }

    public function testRejectsManipulatedCodeAndKeepsOtherData(): void
    {
        $type = $this->formType();
        $type->createForm(['activo' => true]);
        $form = $type->getForm();
        $form->submit(['codalf' => 'CEFE', 'nomes' => 'Curso', 'tipo_codalf' => 'untrusted']);
        self::assertFalse($form->isValid());
        self::assertSame('CEFE', $form->createView()['codalf']->vars['value']);
        self::assertFalse($form->getData()['activo']);
    }

    public function testMarksDataFieldsRequiredButAllowsInactive(): void
    {
        $type = $this->formType();
        $type->createForm();
        $form = $type->getForm();
        foreach (['codalf', 'tipo_codalf', 'nomes', 'nomen', 'desces', 'descen'] as $field) {
            self::assertTrue($form->get($field)->isRequired());
        }
        self::assertFalse($form->get('activo')->isRequired());
    }

    private function formType(): TipoCursoFormType
    {
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new TipoCursoFormFactory())
            ->getFormFactory();
        $repository = $this->createMock(UxxiTipoCursoRepositoryInterface::class);
        $repository->method('findAll')->willReturn([
            new UxxiTipoCurso('48', 'Español', 'Spanish'),
            new UxxiTipoCurso('51', 'Español', 'Spanish'),
            new UxxiTipoCurso('52', null, null),
        ]);
        return new TipoCursoFormType($factory, $repository);
    }
}
