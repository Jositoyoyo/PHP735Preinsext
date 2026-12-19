<?php

namespace Console\Preinsext;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Base\Shared\Console\Command\BaseCommand;
use Base\Shared\Contract\Email\MailerInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudRegistroEnviarEmailCommand extends BaseCommand
{
    /** @var string */
    protected static $defaultName = 'preinsext:solicitud-registro-email';

    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var MailerInterface */
    private $mailerService;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, MailerInterface $mailerService)
    {
        parent::__construct();
        $this->solicitudRepository = $solicitudRepository;
        $this->mailerService = $mailerService;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Envia el email de registro para una solicitud.')
            ->addOption('codnum', null, InputOption::VALUE_REQUIRED, 'Codnum solicitud')
            ->addOption('lang', null, InputOption::VALUE_OPTIONAL, 'Idioma del correo', 'es');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $codnum = $input->getOption('codnum');
        $lang   = $input->getOption('lang');

        if ($codnum === null || !ctype_digit($codnum)) 
        {
            $output->writeln('<error>El parametro --codnum es obligatorio y debe ser numerico.</error>');
            return Command::INVALID;
        }
       
        if (!$solicitud = $this->solicitudRepository->findOneByCodnum($codnum)) 
        {
            $output->writeln('<error>No existe la solicitud indicada.</error>');
            return Command::INVALID;
        }

        $this->mailerService->sendHtml(
            $solicitud->getEmail(),
            $this->translator('registro_solicitud.asunto', [], 'messages', $lang),
            $this->renderHtml('emails/preinsext/registro_solicitud.html.twig', ['solicitud' => $solicitud])
        );

        $output->writeln('<info>Correo enviado</info>');
        return Command::SUCCESS;
        
    }
}
