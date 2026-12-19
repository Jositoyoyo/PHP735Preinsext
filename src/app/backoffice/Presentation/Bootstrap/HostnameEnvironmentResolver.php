<?php

namespace Backoffice\Presentation\Bootstrap;

use Base\Shared\Presentation\Bootstrap\HostnameEnvironmentResolver as EnvironmentResolver;

final class HostnameEnvironmentResolver extends EnvironmentResolver
{
    /** @var string */
    protected $defaultEnvioremt = 'local';

    /** @var array<string, string> */
    protected $hostname =
    [
        'suimpappmad23 ' => 'development',
        'suimpappmad03'  => 'production',
    ];

}
