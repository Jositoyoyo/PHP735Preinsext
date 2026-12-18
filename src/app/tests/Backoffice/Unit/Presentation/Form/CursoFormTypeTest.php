<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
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
        $type->createForm(['any_anyaca' => '2020-21', 'tipo_codalf' => '99', 'centro' => '7', 'fecha_inicio' => '15/06/26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6']);
        $form = $type->getForm();
        $view = $form->createView();
        self::assertSame('2020-21', $view['any_anyaca']->vars['value']);
        self::assertSame('99', $view['tipo_codalf']->vars['value']);
        self::assertSame('7', $view['centro']->vars['value']);
        self::assertSame('2026-06-15', $view['fecha_inicio']->vars['value']);
        self::assertCount(2, $form->get('any_anyaca')->getConfig()->getOption('choices'));
        self::assertSame(['51' => '51', '99' => '99'], $form->get('tipo_codalf')->getConfig()->getOption('choices'));
    }

    public function testValidSubmissionConvertsDatesAndNumbers(): void
    {
        $type = $this->formType();
        $type->createForm(['centro' => '2']);
        $form = $type->getForm();
        $token = $form->createView()['_token']->vars['value'];
        $form->submit([
            '_token' => $token, 'codalf' => '6662', 'any_anyaca' => '2026-27',
            'tipo_codalf' => '51', 'centro' => '2', 'fecha_inicio' => '2026-06-15',
            'fecha_fin' => '2026-06-26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6',
        ]);
        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('15/06/26', $form->getData()['fecha_inicio']);
        self::assertSame('26/06/26', $form->getData()['fecha_fin']);
        self::assertSame(50, $form->getData()['numhor']);
        self::assertSame('51', $form->getData()['tipo_codalf']);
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
            'year' => [['any_anyaca' => '1999-00']],
            'type' => [['tipo_codalf' => 'untrusted']],
            'number' => [['numhor' => 'abc']],
            'date' => [['fecha_inicio' => '2026-02-30']],
            'csrf' => [['_token' => 'invalid']],
        ];
    }

    private function formType(): CursoFormType
    {
        $request = new Request();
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
        $tipos->method('findActive')->willReturn([TipoCurso::create('1', 'X', 'Tipo', null, null, null, 'S', '51')]);
        return new CursoFormType($factory, $periodos, $tipos);
    }
}
