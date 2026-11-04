<?php

use Symfony\Component\HttpFoundation\Request;
use Backoffice\Presentation\Kernel;
use Backoffice\Presentation\Bootstrap\Bootstrap;
use Backoffice\Presentation\Bootstrap\HostnameEnvironmentResolver;
use Base\Shared\Presentation\ErrorHandling\GlobalExceptionHandler;

require __DIR__ . '/vendor/autoload.php';

try {

    $env       = (new HostnameEnvironmentResolver())->resolve();
    $bootstrap = new Bootstrap(__DIR__, $env, '/app/backoffice');
    $container = $bootstrap->buildContainer();
    $kernel    = $container->get(Kernel::class);

    /** @var Kernel $kernel */
    $kernel = $container->get(Kernel::class);
    $kernel->boot($container);

    $request  = Request::createFromGlobals();
    $response = $kernel->handle($request);

    $response->send();
    $kernel->terminate($request, $response);

} catch (Throwable $e) {
    GlobalExceptionHandler::handle($e, true);
}
