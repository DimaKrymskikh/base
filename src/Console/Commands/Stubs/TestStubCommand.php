<?php

namespace Base\Console\Commands\Stubs;

/**
 * Класс консольной команды для создания шаблона unit-теста.
 */
final class TestStubCommand extends StubCommand
{
    /**
     * Создаёт шаблон unit-теста.
     * 
     * @return void
     */
    #[\Override]
    public function execute(): void
    {
        $this->createFile('./tests/', './stubs/test.stub', 'Test.php');
    }
}
