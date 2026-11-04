<?php

namespace Console\Presentation\Bootstrap;

use Base\Shared\Console\Bootstrap\AbstractBootstrap;

class Bootstrap extends AbstractBootstrap
{
    /**
     * @return string[]
     */
    protected function serviceFiles(): array
    {
        $baseServices       = dirname($this->projectRoot) . '/base/src/shared/Presentation/Bootstrap/Services';
        $preinsextServices  = $this->projectRoot . '/app/preinsext/Presentation/Bootstrap/Services';
        $backofficeServices = $this->projectRoot . '/app/backoffice/Presentation/Bootstrap/Services';
        $consoleServices    = $this->projectRoot . '/app/console/Presentation/Bootstrap/Services';

        return [
            $baseServices . '/logger.php',
            $baseServices . '/events.php',
            $baseServices . '/validator.php',
            $baseServices . '/translation.php',
            $baseServices . '/email.php',
            $baseServices . '/others.php',
            $preinsextServices . '/oracle.php',
            $backofficeServices . '/oracle.php',
            $consoleServices . '/console.php',
            $consoleServices . '/twig.php',
            $consoleServices . '/services.php',
        ];
    }
   
}
