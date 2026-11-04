<?php

$projectDir   = dirname(__DIR__, 2);
$baseDir      = dirname($projectDir, 2);

return [
    
    'app_name'    => $_ENV['APP_NAME'],
    'app_version' => $_ENV['APP_VERSION'],
    'any_anyaca'  => $_ENV['ANY_ANYACA'],
    'app_env'     => $_ENV['APP_ENV'],
    'app_show_errors' => (bool) $_ENV['APP_SHOW_ERRORS'],

    'database' => [
        'username' => $_ENV['DB_USERNAME'],
        'password' => $_ENV['DB_PASSWORD'],
        'hostname' => $_ENV['DB_HOST'],
        'char_set' => $_ENV['DB_CHARSET'],
    ],


    'translation' => [
        'default_locale'    => $_ENV['TRANSLATION_DEFAULT_LOCALE'],
        'formarter'         => null,
        'default_path'      => $projectDir . '/Presentation/Translations',
        'cache_dir'         => $baseDir . '/var/cache/translations/console',
        'debug'             => (bool) $_ENV['TRANSLATION_DEBUG'],
    ],

    'logger' => [
        'path'  => $baseDir . '/var/log/' . date('Y-m-d') . '-console.log',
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
        'default_path'      => $baseDir . '/src/console/Presentation/Views',
        'cache_path'        => $baseDir . '/var/twig/console',
        'debug'             => (bool) $_ENV['TWIG_DEBUG'],
        'auto_reload'       => (bool) $_ENV['TWIG_AUTO_RELOAD'],
    ],

    'tmp_upload_dir' => $baseDir . '/datos/documentos/preinsext',

    'app' => [
        'public_url'  => $_ENV['APP_PUBLIC_URL'] ?? ''
    ],

];
