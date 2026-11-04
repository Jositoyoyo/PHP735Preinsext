<?php

namespace Backoffice\Presentation\Bootstrap;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Base\Shared\Presentation\Bootstrap\AbstractBootstrap;

class Bootstrap extends AbstractBootstrap
{

    /**
     * @return string[]
     */
    protected function serviceFiles(): array
    {

        $baseServices      = dirname($this->projectRoot) . '/base/src/shared/Presentation/Bootstrap/Services';
        $backofficeServices = $this->projectRoot . '/app/backoffice/Presentation/Bootstrap/Services';

        return [
            $baseServices . '/logger.php',
            $baseServices . '/token.php',
            $baseServices . '/monolog.php',
            $baseServices . '/validator.php',
            $baseServices . '/translation.php',
            $baseServices . '/form.php',
            $baseServices . '/email.php',
            $baseServices . '/exceptionNotifier.php',
            $baseServices . '/events.php',
            $baseServices . '/others.php',
            $baseServices . '/routing.php',
            $baseServices . '/cookieSession.php',
            $baseServices . '/template.php',
            $baseServices . '/http.php',
            $backofficeServices . '/kernel.php',
            $backofficeServices . '/events.php',
            $backofficeServices . '/twig.php',
            $backofficeServices . '/services.php',
            $backofficeServices . '/oracle.php',
            $backofficeServices . '/session.php',
            $backofficeServices . '/forms.php',
        ];

    }

    /**
     * Construye y retorna el contenedor
     * @return ContainerBuilder
     */
    public function buildContainer(): ContainerBuilder
    {
        $this->loadEnv();
        $container = new ContainerBuilder();
        $this->registerParameters($container);
        $this->setErrorLevel($container);
        $this->registerTwig($container);
        $this->registerServices($container);
        $this->registerRoutes($container);
        $container->compile();
        $this->registerEventSubscribers($container);
        return $container;
    }

}
