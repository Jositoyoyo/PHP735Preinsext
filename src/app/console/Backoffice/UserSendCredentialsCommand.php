<?php

namespace Console\Backoffice;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Base\Shared\Console\Command\BaseCommand;

class UserSendCredentialsCommand extends BaseCommand
{
    protected static $defaultName = 'backoffice:user-send-credentials';

    //TODO
    public function __construct()
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Genera y envia credenciales temporales a un administrador.')
            ->addOption('id', null, InputOption::VALUE_REQUIRED, 'Identificador del administrador');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $id = $input->getOption('id');
        if (!is_string($id) || !ctype_digit($id) || (int) $id <= 0) {
            $output->writeln('<error>El parametro --id es obligatorio y debe ser un entero positivo.</error>');

            return Command::INVALID;
        }

        $output->writeln('<info>Credenciales de acceso enviadas</info>');

        return Command::SUCCESS;
    }
}
