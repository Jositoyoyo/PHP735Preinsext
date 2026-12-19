<?php

namespace Console\Presentation\Bootstrap;

use Base\Shared\Presentation\Bootstrap\HostnameEnvironmentResolver as EnvironmentResolver;

final class HostnameEnvironmentResolver extends EnvironmentResolver
{
    /** @var string */
    protected $defaultEnvioremt = 'local';

    /** @var array<string, string> */
    protected $hostname =
    [
        'suimpappdesmad01' => 'development',
        'suimpappmad03'    => 'production',
    ];

}
