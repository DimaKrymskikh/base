<?php

namespace Base\Console\Commands\Stubs;

/**
 * Класс консольной команды для создания шаблона зависимостей контроллера.
 */
final class ParametersStubCommand extends StubCommand
{
    /**
     * Создаёт шаблон класса, в котором задаются зависимости контроллера.
     * 
     * @return void
     */
    #[\Override]
    public function execute(): void
    {
        $this->createFile('./app/Http/Parameters/', './stubs/parameters.stub', 'Parameters.php');
    }
}
