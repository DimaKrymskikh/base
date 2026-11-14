<?php

namespace Base\Console\Commands\Stubs;

/**
 * Класс консольной команды для создания шаблона контроллера.
 */
final class ControllerStubCommand extends StubCommand
{
    /**
     * Создаёт шаблон контроллера.
     * 
     * @return void
     */
    #[\Override]
    public function execute(): void
    {
        $this->createFile('./app/Http/Controllers/', './stubs/controller.stub', 'Controller.php');
    }
}
