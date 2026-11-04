<?php

namespace Tests\Console\Unit\Support;

use Base\Shared\Console\Command\BaseCommand;
use Symfony\Component\Translation\Loader\ArrayLoader;
use Symfony\Component\Translation\Translator;
use Twig\Environment;
use Twig\Loader\ArrayLoader as TwigArrayLoader;

abstract class ConsoleCommandUnitTestCase extends \PHPUnit\Framework\TestCase
{
    protected function configureCommand(BaseCommand $command, array $templates = []): void
    {
        $command->setTwig(new Environment(new TwigArrayLoader($templates)));

        $translator = new Translator('es');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', [
            'registro_solicitud.asunto' => 'Asunto registro',
            'referencia.asunto' => 'Asunto referencia',
        ], 'es', 'messages');
        $translator->addResource('array', [
            'registro_solicitud.asunto' => 'Registration subject',
            'referencia.asunto' => 'Reference subject',
        ], 'en', 'messages');
        $command->setTranslator($translator);
    }
}
