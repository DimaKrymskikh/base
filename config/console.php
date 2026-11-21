<?php

use Base\Contracts\Constants\DefaultConfig;

$db = require_once __DIR__.'/db.php';

return (object) [
    // url приложения должен быть задан обязательно
    'app_url' => dirname(__DIR__).'/testsupport',
    
    // Журналы ('folder' - папка, 'file' - префикс файла)
    'logs' => (object) [
        // Активы
        'assets' => (object) [
            'folder' => DefaultConfig::LogsAssetsFolder->value,
            'file' => DefaultConfig::LogsAssetsFile->value,
        ],
        // Ошибки и исключения
        'errors' => (object) [
            'folder' => DefaultConfig::LogsErrorsFolder->value,
            'file' => DefaultConfig::LogsErrorsFile->value,
        ],
    ],
    
    'db' => $db,
    'commands' => [
        'make' => [
            'controller' => (object) [
                    'description' => 'Создаёт шаблон контроллера.',
                    'className' => \Base\Console\Commands\Stubs\ControllerStubCommand::class,
                ],
            'modifiers' => (object) [
                    'description' => 'Создаёт шаблон класса модификаторов.',
                    'className' => \Base\Console\Commands\Stubs\ModifiersStubCommand::class,
                ],
            'parameters' => (object) [
                    'description' => 'Создаёт шаблон класса, в котором задаются зависимости контроллера.',
                    'className' => \Base\Console\Commands\Stubs\ParametersStubCommand::class,
                ],
            'queries' => (object) [
                    'description' => 'Создаёт шаблон класса запросов.',
                    'className' => \Base\Console\Commands\Stubs\QueriesStubCommand::class,
                ],
            'request' => (object) [
                    'description' => 'Создаёт шаблон класса для обработки поступившего запроса.',
                    'className' => \Base\Console\Commands\Stubs\RequestStubCommand::class,
                ],
            'test_provider' => (object) [
                    'description' => 'Создаёт шаблон unit-теста с провайдерами.',
                    'className' => \Base\Console\Commands\Stubs\TestProviderStubCommand::class,
                ],
            'test' => (object) [
                    'description' => 'Создаёт шаблон unit-теста.',
                    'className' => \Base\Console\Commands\Stubs\TestStubCommand::class,
                ],
        ],
        'remove' => [
            'assets' => (object) [
                    'description' => 'Удаляет файлы assets в заданном временном диапазоне. У команды два обязательных параметра: начало диапазона, конец диапазона. Формат дат: Y-m-d.',
                    'className' => \Base\Console\Commands\Cleaning\AssetsRemoveCommand::class,
            ],
            'errors' => (object) [
                    'description' => 'Удаляет файлы errors в заданном временном диапазоне. У команды два обязательных параметра: начало диапазона, конец диапазона. Формат дат: Y-m-d.',
                    'className' => \Base\Console\Commands\Cleaning\ErrorsRemoveCommand::class,
            ]
        ]
    ]
];
