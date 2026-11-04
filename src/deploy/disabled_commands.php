<?php

namespace Deployer;

/**
 * Bloquea comandos sensibles cuando se invocan directamente desde CLI.
 * Las tareas pueden seguir ejecutandose como parte de flujos compuestos.
 */
$disabledDirectCommands = [
    'deploy',
    'blackjack',
    'completion',
    'config',
    'deploy:clean_remote',
    'deploy:confirm',
    'deploy:summary',
    'deploy:upload_code',
    'self-update',
    'ssh',
    'tree',
];

$requestedCommand = getRequestedCliCommand($_SERVER['argv'] ?? []);

if ($requestedCommand !== null && in_array($requestedCommand, $disabledDirectCommands, true)) {
    throw new \RuntimeException(
        "El comando '{$requestedCommand}' esta deshabilitado para ejecucion directa desde CLI."
    );
}

function getRequestedCliCommand(array $argv): ?string
{
    $skipNextValue = false;
    $optionsWithValue = [
        '-f' => true,
        '--file' => true,
    ];

    foreach (array_slice($argv, 1) as $argument) {
        if ($skipNextValue) {
            $skipNextValue = false;
            continue;
        }

        if ($argument === '--') {
            continue;
        }

        if (strpos($argument, '--') === 0) {
            $optionName = explode('=', $argument, 2)[0];

            if (isset($optionsWithValue[$optionName]) && strpos($argument, '=') === false) {
                $skipNextValue = true;
            }

            continue;
        }

        if (strpos($argument, '-') === 0) {
            if (isset($optionsWithValue[$argument])) {
                $skipNextValue = true;
            }

            continue;
        }

        return $argument;
    }

    return null;
}
