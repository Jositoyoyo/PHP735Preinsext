<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Entity\Centro\Centro;
use Backoffice\Domain\Repository\Centro\CentroRepositoryInterface;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Presentation\Form\Curso\CursoFormFactory;
use Backoffice\Presentation\Form\Curso\CursoFormType;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Security\Csrf\TokenStorage\SessionTokenStorage;
use Symfony\Component\Validator\Validation;

class CursoFormTypeTest extends TestCase
{
    public function testLoadsChoicesAndPreservesHistoricalValues(): void
    {
        $type = $this->formType();
        $type->createForm(['any_anyaca' => '2020-21', 'tipo_codnum' => '99', 'centro' => '7', 'fecha_inicio' => '15/06/26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6']);
        $form = $type->getForm();
        $view = $form->createView();
        self::assertSame('2020-21', $view['any_anyaca']->vars['value']);
        self::assertSame('99', $view['tipo_codnum']->vars['value']);
        self::assertSame('7', $view['centro']->vars['value']);
        self::assertSame('7', $view['centro']->vars['choices'][1]->label);
        self::assertSame('2026-06-15', $view['fecha_inicio']->vars['value']);
        self::assertCount(2, $form->get('any_anyaca')->getConfig()->getOption('choices'));
        $choices = $view['tipo_codnum']->vars['choices'];
        self::assertCount(1, $choices);
        self::assertSame('99', $choices[0]->label);
        self::assertSame('99', $choices[0]->value);
    }

    public function testCentersUseNamesAndCodesIncludingRepeatedNames(): void
    {
        $type = $this->formType(null, [new Centro('2', 'Sede'), new Centro('3', 'Sede'), new Centro('4', null)]);
        $type->createForm(['centro' => '2', 'anio' => 2026]);
        $view = $type->getForm()->createView();
        self::assertSame('2', $view['centro']->vars['value']);
        self::assertSame(['Sede', 'Sede', '4'], array_map(static function ($choice) { return $choice->label; }, $view['centro']->vars['choices']));
        self::assertSame(['2', '3', '4'], array_map(static function ($choice) { return $choice->value; }, $view['centro']->vars['choices']));
        self::assertSame('2026', $view['anio']->vars['value']);
    }

    public function testEditKeepsInactiveTypeByItsInternalIdentifier(): void
    {
        $historical = TipoCurso::create('42', 'Tipo histórico', null, null, null, 'N', '51', '2026-27');
        $type = $this->formType([], null, 'es', [$historical]);
        $type->createForm(['any_anyaca' => '2026-27', 'tipo_codnum' => '42']);
        $view = $type->getForm()->createView()['tipo_codnum'];
        self::assertSame('42', $view->vars['value']);
        self::assertSame('Tipo histórico', $view->vars['choices'][0]->label);
    }

    public function testCalendarChoicesUseLocaleAndKeepHistoricalValues(): void
    {
        $type = $this->formType(null, null, 'en');
        $type->createForm(['mes' => '6', 'num_semanas' => '9']);
        $view = $type->getForm()->createView();
        self::assertSame('June', $view['mes']->vars['choices'][0]->label);
        self::assertSame('Two weeks', $view['num_semanas']->vars['choices'][1]->label);
        self::assertSame('9', $view['num_semanas']->vars['value']);
        self::assertSame('true', $view['num_semanas']->vars['choices'][2]->attr['data-historical']);
    }

    public function testRejectsUnknownCalendarChoices(): void
    {
        $type = $this->formType();
        $type->createForm();
        $form = $type->getForm();
        $form->submit(['_token' => $form->createView()['_token']->vars['value'], 'mes' => '99', 'num_semanas' => '99']);
        self::assertFalse($form->get('mes')->isSynchronized());
        self::assertFalse($form->get('num_semanas')->isSynchronized());
    }

    public function testUndefinedWeekZeroIsAValidChoice(): void
    {
        $type = $this->formType();
        $type->createForm(['centro' => '2', 'any_anyaca' => '2026-27']);
        $form = $type->getForm();
        $form->submit([
            '_token' => $form->createView()['_token']->vars['value'], 'codalf' => '1',
            'nomes' => 'Nombre', 'nomen' => 'Name', 'tipo_codnum' => '1', 'centro' => '2',
            'fecha_inicio' => '2026-06-15', 'fecha_fin' => '2026-06-30',
            'numhor' => '50', 'num_semanas' => '0', 'mes' => '6', 'anio' => '2026',
        ]);
        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('0', $form->getData()['num_semanas']);
    }

    /** @dataProvider numericFields */
    public function testNumericFieldBoundaries(string $field, string $value, bool $valid): void
    {
        $type = $this->formType();
        $type->createForm(['centro' => '2', 'any_anyaca' => '2026-27']);
        $form = $type->getForm();
        $data = [
            '_token' => $form->createView()['_token']->vars['value'], 'codalf' => '1',
            'nomes' => 'Nombre', 'nomen' => 'Name', 'tipo_codnum' => '1', 'centro' => '2',
            'fecha_inicio' => '2026-06-15', 'fecha_fin' => '2026-06-30',
            'numhor' => '0', 'num_semanas' => '0', 'mes' => '6', 'anio' => '1',
        ];
        $data[$field] = $value;
        $form->submit($data);
        self::assertSame($valid, $form->isValid(), (string) $form->getErrors(true));
        if (!$valid) {
            self::assertGreaterThan(0, count($form->get($field)->getErrors()));
        }
    }

    public function numericFields(): array
    {
        return [
            ['numhor', '0', true], ['numhor', '25', true], ['numhor', '-25', false],
            ['numhor', '1.5', false], ['anio', '1', true], ['anio', '2026', true],
            ['anio', '0', false], ['anio', '-2022', false], ['anio', '1.5', false],
        ];
    }

    public function testEditKeepsExistingYearAndInvalidSubmissionKeepsNewValues(): void
    {
        $type = $this->formType();
        $type->createForm(['centro' => '7', 'anio' => 2020]);
        $form = $type->getForm();
        self::assertSame('2020', $form->createView()['anio']->vars['value']);
        $token = $form->createView()['_token']->vars['value'];
        $form->submit([
            '_token' => $token, 'codalf' => '6662', 'any_anyaca' => '2026-27',
            'centro' => '7', 'anio' => '2024', 'tipo_codnum' => 'invalid',
        ]);
        self::assertFalse($form->isValid());
        $view = $form->createView();
        self::assertSame('7', $view['centro']->vars['value']);
        self::assertSame('2024', $view['anio']->vars['value']);
    }

    public function testActiveSelectionDisplaysSpanishNameAndKeepsCode(): void
    {
        $type = $this->formType([
            TipoCurso::create('2', 'Español con fines específicos', null, null, null, 'S', '48'),
        ]);
        $type->createForm(['tipo_codnum' => '2']);
        $view = $type->getForm()->createView()['tipo_codnum'];
        self::assertSame('2', $view->vars['value']);
        self::assertSame('Español con fines específicos', $view->vars['choices'][0]->label);
        self::assertSame('2', $view->vars['choices'][0]->value);
        self::assertCount(1, $view->vars['choices']);
    }

    public function testDuplicateAndEmptyNamesKeepEachCode(): void
    {
        $type = $this->formType([
            TipoCurso::create('1', 'Español', null, null, null, 'S', '48'),
            TipoCurso::create('2', 'Español', null, null, null, 'S', '51'),
            TipoCurso::create('3', '', null, null, null, 'S', '52'),
        ]);
        $type->createForm();
        $choices = $type->getForm()->createView()['tipo_codnum']->vars['choices'];
        self::assertCount(3, $choices);
        self::assertSame(['Español', 'Español', '3'], array_map(static function ($choice) { return $choice->label; }, $choices));
        self::assertSame(['1', '2', '3'], array_map(static function ($choice) { return $choice->value; }, $choices));
    }

    public function testValidSubmissionConvertsDatesAndNumbers(): void
    {
        $type = $this->formType();
        $type->createForm(['centro' => '2', 'any_anyaca' => '2026-27']);
        $form = $type->getForm();
        foreach (['codalf', 'nomes', 'nomen', 'tipo_codnum', 'numhor', 'fecha_inicio', 'fecha_fin', 'num_semanas', 'mes', 'anio', 'centro'] as $field) {
            self::assertTrue($form->get($field)->isRequired(), $field);
        }
        self::assertFalse($form->get('desces')->isRequired());
        self::assertFalse($form->get('descen')->isRequired());
        self::assertTrue($form->get('any_anyaca')->isDisabled());
        $token = $form->createView()['_token']->vars['value'];
        $form->submit([
            '_token' => $token, 'codalf' => '6662', 'any_anyaca' => '1999-00',
            'tipo_codnum' => '1', 'centro' => '2', 'fecha_inicio' => '2026-06-15',
            'fecha_fin' => '2026-06-26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6',
            'anio' => '2026',
            'nomes' => 'Nombre', 'nomen' => 'Name', 'desces' => '', 'descen' => '',
        ]);
        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertNull($form->getData()['desces']);
        self::assertNull($form->getData()['descen']);
        self::assertSame('15/06/26', $form->getData()['fecha_inicio']);
        self::assertSame('26/06/26', $form->getData()['fecha_fin']);
        self::assertSame(50, $form->getData()['numhor']);
        self::assertSame('1', $form->getData()['tipo_codnum']);
        self::assertSame('2', $form->getData()['centro']);
        self::assertSame('2026-27', $form->getData()['any_anyaca']);
        self::assertSame(2026, $form->getData()['anio']);
    }

    public function testExistingAcademicYearCannotBeChanged(): void
    {
        $type = $this->formType();
        $type->createForm(['any_anyaca' => '2020-21']);
        $form = $type->getForm();
        $form->submit(['_token' => $form->createView()['_token']->vars['value'], 'any_anyaca' => '2026-27']);
        self::assertTrue($form->get('any_anyaca')->isDisabled());
        self::assertSame('2020-21', $form->getData()['any_anyaca']);
    }

    public function testEmptyFieldsShowErrorsEvenWhenAnotherFieldIsInvalid(): void
    {
        $type = $this->formType();
        $type->createForm();
        $form = $type->getForm();
        $form->submit([
            '_token' => $form->createView()['_token']->vars['value'],
            'tipo_codnum' => 'invalid',
        ]);

        self::assertFalse($form->isValid());
        foreach (['codalf', 'nomes', 'nomen', 'numhor', 'fecha_inicio', 'fecha_fin', 'num_semanas', 'mes', 'anio', 'centro'] as $field) {
            self::assertGreaterThan(0, count($form->get($field)->getErrors()), $field);
        }
        self::assertGreaterThan(0, count($form->get('tipo_codnum')->getErrors()));
    }

    /** @dataProvider invalidSubmissions */
    public function testRejectsInvalidInput(array $values): void
    {
        $type = $this->formType();
        $type->createForm(['centro' => '2']);
        $form = $type->getForm();
        $data = ['_token' => $form->createView()['_token']->vars['value'], 'codalf' => '1', 'any_anyaca' => '2026-27'];
        $form->submit(array_merge($data, $values));
        self::assertFalse($form->isValid());
    }

    public function invalidSubmissions(): array
    {
        return [
            'type' => [['tipo_codnum' => 'untrusted']],
            'number' => [['numhor' => 'abc']],
            'date' => [['fecha_inicio' => '2026-02-30']],
            'csrf' => [['_token' => 'invalid']],
            'center' => [['centro' => 'invalid']],
            'calendar year' => [['anio' => 'invalid']],
        ];
    }

    private function formType(?array $courseTypes = null, ?array $centerList = null, string $locale = 'es', array $historicalTypes = []): CursoFormType
    {
        $request = new Request();
        $request->setLocale($locale);
        $request->setSession(new Session(new MockArraySessionStorage()));
        $stack = new RequestStack();
        $stack->push($request);
        $csrf = new CsrfTokenManager(null, new SessionTokenStorage($stack));
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension($csrf))
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new CursoFormFactory())
            ->getFormFactory();
        $periodos = $this->createMock(PeriodoRepositoryInterface::class);
        $periodo = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', true);
        $periodos->method('findAll')->willReturn([$periodo, $periodo]);
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->method('findActive')->willReturn($courseTypes ?? [TipoCurso::create('1', 'Tipo', null, null, null, 'S', '51', '2026-27')]);
        $tipos->method('findAll')->willReturn($historicalTypes);
        $centros = $this->createMock(CentroRepositoryInterface::class);
        $centros->method('findAll')->willReturn($centerList ?? [new Centro('2', 'Sede')]);
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => 6, 'desces' => 'Junio', 'descen' => 'June']]);
        $uimp->method('findAllSemanas')->willReturn([
            (object) ['numero' => 0, 'desces' => 'Sin definir', 'descen' => 'Not defined'],
            (object) ['numero' => 2, 'desces' => 'Dos semanas', 'descen' => 'Two weeks'],
        ]);
        return new CursoFormType($factory, $periodos, $tipos, $centros, $uimp, $stack);
    }
}
