<?php

namespace Base\Console\Commands\Stubs;

/**
 * Класс консольной команды для создания шаблона обработки параметров http-запроса.
 */
final class RequestStubCommand extends StubCommand
{
    /**
     * Сооздаёт шаблон класса для обработки параметров http-запроса.
     * 
     * @return void
     */
    #[\Override]
    public function execute(): void
    {
        $this->createFile('./app/Http/Requests/', './stubs/request.stub', 'Request.php');
    }
}
