<?php

// Localiza el despliegue compartido en la estructura del sitio o junto al proyecto.
$baseDeployCandidates = [
    dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'html' . DIRECTORY_SEPARATOR . 'base' . DIRECTORY_SEPARATOR . 'deploy',
    dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'base' . DIRECTORY_SEPARATOR . 'deploy',
];

$baseDeployPath = null;
foreach ($baseDeployCandidates as $candidate) {
    if (is_dir($candidate)) {
        $baseDeployPath = $candidate;
        break;
    }
}

if ($baseDeployPath === null) {
    throw new RuntimeException(
        'No se encuentra la carpeta deploy del proyecto base. Rutas comprobadas: '
        . implode(', ', $baseDeployCandidates)
    );
}

// Las clases comunes no forman parte del autoload PSR-4 del proyecto base.
foreach ([
    'DailyMarkdownLogWriter.php',
    'DeploymentLogWriter.php',
    'QualityLogWriter.php',
    'DeploymentVersionGenerator.php',
] as $baseDeployClass) {
    $baseDeployFile = $baseDeployPath . DIRECTORY_SEPARATOR . $baseDeployClass;
    if (!is_file($baseDeployFile)) {
        throw new RuntimeException("Falta un fichero de despliegue de base: {$baseDeployFile}");
    }

    require_once $baseDeployFile;
}

require_once $baseDeployPath . DIRECTORY_SEPARATOR . 'disabled_commands.php';
require_once $baseDeployPath . DIRECTORY_SEPARATOR . 'utils.php';
require_once $baseDeployPath . DIRECTORY_SEPARATOR . 'deployment.php';
