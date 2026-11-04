<?php


use Symfony\Component\Console\Output\ConsoleOutput;
use Console\Presentation\Bootstrap\Bootstrap;
use Console\Presentation\Bootstrap\HostnameEnvironmentResolver;
use Console\Presentation\Kernel;

require __DIR__ . '/vendor/autoload.php';

try {

    $env       = (new HostnameEnvironmentResolver())->resolve();
    $bootstrap = new Bootstrap(__DIR__, $env, '/app/console');
    $container = $bootstrap->buildContainer();
    $kernel    = $container->get(Kernel::class);

    $kernel->run($_SERVER['argv'] ?? []);
    exit(0);

} catch (Throwable $exception) 
{

    $output = new ConsoleOutput();
    $output->writeln('<error>' . $exception->getMessage() . '</error>');
    $output->writeln($exception->getFile() . ':' . $exception->getLine());
    exit(1);

}
