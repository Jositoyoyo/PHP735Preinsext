<?php

namespace Console\Common;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class PruebaSumaCommand extends Command
{
    /** @var string */
    protected static $defaultName = 'common:prueba-suma';

    protected function configure(): void
    {
        $this
            ->setDescription('Suma N numeros recibidos como argumentos.')
            ->addArgument('numeros', InputArgument::IS_ARRAY | InputArgument::REQUIRED, 'Numeros a sumar');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var string[] $numeros */
        $numeros = $input->getArgument('numeros');
        $suma = 0.0;

        foreach ($numeros as $numero) {
            if (!is_numeric($numero)) {
                $output->writeln('<error>Todos los argumentos deben ser numericos.</error>');

                return Command::INVALID;
            }

            $suma += (float) $numero;
        }

        $output->writeln('Resultado: ' . $this->formatNumber($suma));

        return Command::SUCCESS;
    }

    private function formatNumber(float $number): string
    {
        if (floor($number) === $number) {
            return (string) (int) $number;
        }

        return rtrim(rtrim(sprintf('%.10F', $number), '0'), '.');
    }
}
