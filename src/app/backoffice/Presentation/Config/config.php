<?php

$projectDir   = dirname(__DIR__, 2);
$baseDir      = dirname($projectDir, 2);
$sessionDir   = $baseDir . '/var/sessions/backoffice';
$documentsDir = '/datos/documentos/preinsext';

return [
    
    'app_name'    => $_ENV['APP_NAME'],
    'any_anyaca'  => $_ENV['ANY_ANYACA'],
    'app_env'     => $_ENV['APP_ENV'],
    'app_show_errors' => (bool) $_ENV['APP_SHOW_ERRORS'],

    'database' => [
        'username' => $_ENV['DB_USERNAME'],
        'password' => $_ENV['DB_PASSWORD'],
        'hostname' => $_ENV['DB_HOST'],
        'char_set' => $_ENV['DB_CHARSET'],
    ],

    'session' => [
        'cookie_lifetime'   => (int) $_ENV['SESSION_COOKIE_LIFETIME'],
        'gc_maxlifetime'    => (int) $_ENV['SESSION_GC_MAXLIFETIME'],
        'name'              => $_ENV['SESSION_COOKIE_NAME'],
        'cookie_path'       => $_ENV['SESSION_COOKIE_PATH'],
        'save_path'         => $sessionDir,
        'session_key_name'  => $_ENV['SESSION_KEY_NAME'],
        'cookie_secure'     => (bool) $_ENV['SESSION_COOKIE_SECURE'],
        'cookie_httponly'   => (bool) $_ENV['SESSION_COOKIE_HTTPONLY'],
        'cookie_samesite'   => $_ENV['SESSION_COOKIE_SAMESITE'],
    ],

    'translation' => [
        'default_locale'    => $_ENV['TRANSLATION_DEFAULT_LOCALE'],
        'formarter'         => null,
        'default_path'      => $projectDir . '/Presentation/Translations',
        'cache_dir'         => $baseDir . '/var/cache/translations/backoffice',
        'debug'             => (bool) $_ENV['TRANSLATION_DEBUG'],
    ],

    'logger' => [
        'path'  => $baseDir . '/var/log/' . date('Y-m-d') . '-backoffice.log',
        'level' => $_ENV['LOGGER_LEVEL'],
        'name'  => $_ENV['LOGGER_NAME'],
    ],

    'mail' => [
        'dsn'           => $_ENV['MAIL_DSN'],
        'sender_email'  => $_ENV['MAIL_SENDER_EMAIL'],
        'sender_name'   => $_ENV['MAIL_SENDER_NAME'],
    ],

    'send_err_email' => (bool) $_ENV['SEND_ERR_EMAIL'],
    'email_cau'      => $_ENV['EMAIL_CAU'],
    'email_pruebas'  => $_ENV['EMAIL_PRUEBAS'],
    'email_admin'    => $_ENV['EMAIL_ADMIN'],
    'email_noreply'  => $_ENV['EMAIL_NOREPLY'],

    'errors' => [
        'display_errors'  => $_ENV['DISPLAY_ERRORS'],
        'log_errors'      => $_ENV['LOG_ERRORS'],
        'error_reporting' => E_ALL,
    ],

    'twig' => [
        'default_path'      => $projectDir . '/Presentation/Views',
        'backoffice_path'   => $projectDir . '/Presentation/Views',
        'cache_path'        => $baseDir . '/var/twig/backoffice',
        'debug'             => (bool) $_ENV['TWIG_DEBUG'],
        'auto_reload'       => (bool) $_ENV['TWIG_AUTO_RELOAD'],
    ],

    'routes_path'    => $projectDir . '/Presentation/Routes/routes.php',
    //'sqlite_path'    => $baseDir . '/database/preinsext.db',
    'tmp_upload_dir' => $documentsDir,
    'carta_confirmacion_storage_dir' => $documentsDir . '/cartas-confirmacion',

    'app' => [
        'base_path'   => '/base',
        'public_path' => '/preinsext/app/backoffice/wwwroot',
        'shared_path' => '/base/public/shared',
    ],

];
