<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that is utilized to write
    | messages to your logs. The value provided here should match one of
    | the channels present in the list of "channels" configured below.
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecations Log Channel
    |--------------------------------------------------------------------------
    |
    | This option controls the log channel that should be used to log warnings
    | regarding deprecated PHP and library features. This allows you to get
    | your application ready for upcoming major versions of dependencies.
    |
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => env('LOG_DEPRECATIONS_TRACE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Laravel
    | utilizes the Monolog PHP logging library, which includes a variety
    | of powerful log handlers and formatters that you're free to use.
    |
    | Available drivers: "single", "daily", "monthly", "slack", "syslog",
    |                    "errorlog", "monolog", "custom", "stack"
    |
    */

    'channels' => [

        'stack' => [
            'driver' => 'stack',
            'channels' => explode(',', (string) env('LOG_STACK', 'single')),
            'ignore_exceptions' => false,
        ],

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'max_files' => env('LOG_DAILY_DAYS', 14),
            'replace_placeholders' => true,
        ],

        'monthly' => [
            'driver' => 'monthly',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'max_files' => 3,
            'replace_placeholders' => true,
        ],

        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => env('LOG_SLACK_USERNAME', env('APP_NAME', 'Laravel')),
            'emoji' => env('LOG_SLACK_EMOJI', ':boom:'),
            'level' => env('LOG_LEVEL', 'critical'),
            'replace_placeholders' => true,
        ],

        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://'.env('PAPERTRAIL_URL').':'.env('PAPERTRAIL_PORT'),
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'handler_with' => [
                'stream' => 'php://stderr',
            ],
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
            'facility' => env('LOG_SYSLOG_FACILITY', LOG_USER),
            'replace_placeholders' => true,
        ],

        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],

        "new_rekord" => [
            "driver" => "daily",
            "name" => "NEW-REKORD",
            "path" => storage_path( "logs/new-rekord.log" ),
            "level" => "notice",
            "days" => 7,
            "formatter" => Monolog\Formatter\LineFormatter::class,
            "formatter_with" => [
                "format" => "[%datetime%] %channel%.%level_name%: %message% \n %context%, %extra% \n",
                "dateFormat" => "Y-m-d H:i:s",
                "allowLineLineBreaks" => true,
                "ignoreEmptyContextAndExtra" => true,
            ],
        ],

        "rekord_update" => [
            "driver" => "daily",
            "name" => "REKORD-UPDATE",
            "path" => storage_path( "logs/rekord-update.log" ),
            "level" => "notice",
            "days" => 7,
            "formatter" => Monolog\Formatter\LineFormatter::class,
            "formatter_with" => [
                "format" => "[%datetime%] %channel%.%level_name%: %message% \n %context% %extra% \n",
                "dateFormat" => "Y-m-d H:i:s",
                "allowInLineLineBreaks" => true,
                "ignoreEmptyContextAndExtra" => true,
            ],
        ],
                // Típus felvétele
        "type_create" => [
            "driver" => "single",
            "path" => storage_path("logs/type-create.log"),
            "level" => "info",
        ],

        // Típus módosítása
        "type_update" => [
            "driver" => "single",
            "path" => storage_path("logs/type-update.log"),
            "level" => "info",
        ],

        // Típus törlése
        "type_delete" => [
            "driver" => "single",
            "path" => storage_path("logs/type-delete.log"),
            "level" => "info",
        ],

        // Kiszerelés felvétele
        "package_create" => [
            "driver" => "single",
            "path" => storage_path("logs/package-create.log"),
            "level" => "info",
        ],

        // Kiszerelés módosítása
        "package_update" => [
            "driver" => "single",
            "path" => storage_path("logs/package-update.log"),
            "level" => "info",
        ],

        // Kiszerelés törlése
        "package_delete" => [
            "driver" => "single",
            "path" => storage_path("logs/package-delete.log"),
            "level" => "info",
        ],
    ],

];
