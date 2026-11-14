<?php

$db = require_once __DIR__.'/db.php';

return (object) [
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
        ]
    ]
];
