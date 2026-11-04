<?php


use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use Base\Shared\Console\Command\BaseCommand;
use Console\Presentation\Kernel;

use Console\Common\PruebaSumaCommand;

//Preinsext
use Console\Preinsext\SolicitudRegistroEnviarEmailCommand;
use Console\Preinsext\ReferenciaEnviarEmailCommand;

//Backoffice
use Console\Backoffice\LoginRecoverCredentialsCommand; // TODO => hay que trabajar esto
use Console\Backoffice\UserSendCredentialsCommand; // TODO => hay que implementar

return static function (ContainerConfigurator $configurator): void 
{
    
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $services->instanceof(BaseCommand::class)
        ->call('setTwig', [service(Environment::class)])
        ->call('setTranslator', [service(TranslatorInterface::class)]);

    $services->set(SolicitudRegistroEnviarEmailCommand::class);
    $services->set(ReferenciaEnviarEmailCommand::class);
    $services->set(LoginRecoverCredentialsCommand::class);
    $services->set(UserSendCredentialsCommand::class);
    $services->set(PruebaSumaCommand::class);

    $services->set(Kernel::class)
        ->arg('$container', service('service_container'))
        ->arg('$commandMap', [
            'common:prueba-suma' => [
                'service' => PruebaSumaCommand::class,
                'description' => 'Suma N numeros recibidos como argumentos.',
            ],
            'preinsext:solicitud-registro-email' => [
                'service' => SolicitudRegistroEnviarEmailCommand::class,
                'description' => 'Envia el email de registro para una solicitud.',
            ],
            'preinsext:referencia-enviar-email' => [
                'service' => ReferenciaEnviarEmailCommand::class,
                'description' => 'Envia el email de referencia.',
            ],
            'backoffice:security-recover-credentials' => [
                'service' => LoginRecoverCredentialsCommand::class,
                'description' => 'Resetea y envia las credenciales de acceso de un administrador.',
            ],
            'backoffice:user-send-credentials' => [
                'service' => UserSendCredentialsCommand::class,
                'description' => 'Genera y envia credenciales temporales a un administrador.',
            ]
        ])
        ->public();
};
