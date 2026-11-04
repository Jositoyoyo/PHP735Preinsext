<?php

namespace Console\Presentation\Bootstrap;

use Base\Shared\Presentation\Bootstrap\HostnameEnvironmentResolver as EnvironmentResolver;

final class HostnameEnvironmentResolver extends EnvironmentResolver
{
    protected $defaultEnvioremt = 'local';

    protected $hostname = 
    [
        'suimpappdesmad01' => 'development',
        'suimpappmad03'    => 'production',
    ];

}
