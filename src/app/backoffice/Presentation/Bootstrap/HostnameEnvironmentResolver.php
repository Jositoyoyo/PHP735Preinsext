<?php

namespace Backoffice\Presentation\Bootstrap;

use Base\Shared\Presentation\Bootstrap\HostnameEnvironmentResolver as EnvironmentResolver;

final class HostnameEnvironmentResolver extends EnvironmentResolver
{
    protected $defaultEnvioremt = 'local';

    protected $hostname = 
    [
        'suimpappmad23 ' => 'development',
        'suimpappmad03'  => 'production',
    ];

}
