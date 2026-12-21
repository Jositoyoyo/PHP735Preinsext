<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Presentation\Form\Curso\CursoListFormFactory;
use Backoffice\Presentation\Form\Curso\CursoListFormType;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Contracts\Translation\TranslatorInterface;

class CursoListFormTypeTest extends TestCase
{
    /** @dataProvider locales */
    public function testFormUsesCataloguesAndPreservesSelectedValues(string $locale, string $label): void
    {
        $type = $this->formType($locale);
        $type->createForm(CursoListCriteria::fromArray([
            'codigo' => 'ABC', 'tipo_curso' => '2', 'semanas' => '0', 'mes' => '6',
            'fecha_inicio' => '2026-06-01', 'fecha_fin' => '2026-06-30', 'estado' => 'N',
        ], '2026-27'));
        $form = $type->getForm();
        $view = $form->createView();
        self::assertSame('GET', $view->vars['method']);
        self::assertSame('codigo', $view['codigo']->vars['full_name']);
        self::assertFalse($form->has('any_anyaca'));
        self::assertSame('0', $view['semanas']->vars['value']);
        self::assertSame('2', $view['tipo_curso']->vars['value']);
        self::assertSame($label, $view['tipo_curso']->vars['choices'][0]->label);
        self::assertSame($label, $view['tipo_curso']->vars['choices'][1]->label);
        self::assertSame('2026-06-01', $view['fecha_inicio']->vars['value']);
        self::assertSame('N', $view['estado']->vars['value']);
        self::assertCount(2, $view['tipo_curso']->vars['choices']);
    }

    public function locales(): array { return [['es', 'Español'], ['en', 'Spanish']]; }

    public function testUnknownHistoricNumericChoicesArePreserved(): void
    {
        $type = $this->formType('es');
        $type->createForm(CursoListCriteria::fromArray(['tipo_curso' => '9', 'semanas' => '8', 'mes' => '12'], '2026-27'));
        $view = $type->getForm()->createView();
        foreach (['tipo_curso' => '9', 'semanas' => '8', 'mes' => '12'] as $field => $value) {
            self::assertSame($value, $view[$field]->vars['value']);
        }
    }

    /** @dataProvider invalidFilters */
    public function testCriteriaErrorsAreAttachedToFields(array $filters, string $field): void
    {
        $type = $this->formType('es');
        $type->createForm(CursoListCriteria::fromArray($filters, '2026-27'));
        $form = $type->getForm();
        self::assertCount(1, $form->get($field)->getErrors());
        if ($field === 'fecha_inicio') {
            self::assertSame('', $form->createView()[$field]->vars['value']);
        }
    }

    public function invalidFilters(): array
    {
        return [
            [['semanas' => ['2']], 'semanas'], [['tipo_curso' => 'abc'], 'tipo_curso'],
            [['fecha_inicio' => '2026-02-30'], 'fecha_inicio'],
            [['fecha_inicio' => '2026-07-01', 'fecha_fin' => '2026-06-30'], 'fecha_fin'],
        ];
    }

    private function formType(string $locale): CursoListFormType
    {
        $factory = Forms::createFormFactoryBuilder()->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addType(new CursoListFormFactory())->getFormFactory();
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllSemanasIncludingInactive')->willReturn([(object) ['numero' => 0, 'desces' => 'Sin definir', 'descen' => 'Not defined']]);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => 6, 'desces' => 'Junio', 'descen' => 'June']]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findAll')->willReturn([
            TipoCurso::create('1', 'Español', 'Spanish', null, null, 'S', '48', '2026-27'),
            TipoCurso::create('2', 'Español', 'Spanish', null, null, 'N', '51', '2026-27'),
            TipoCurso::create('3', 'Otro', 'Other', null, null, 'S', '52', '2025-26'),
        ]);
        $request = new Request();
        $request->setLocale($locale);
        $stack = new RequestStack();
        $stack->push($request);
        $type = new CursoListFormType($factory, $uimp, $types, $stack);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $type->setTranslator($translator);
        return $type;
    }
}
