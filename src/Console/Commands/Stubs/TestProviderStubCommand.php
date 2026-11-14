<?php

namespace Base\Console\Commands\Stubs;

/**
 * Класс консольной команды для создания шаблона unit-теста с провайдерами.
 */
final class TestProviderStubCommand extends StubCommand
{
    /**
     * Создаёт шаблон unit-теста с провайдерами.
     * 
     * @return void
     */
    #[\Override]
    public function execute(): void
    {
        $this->createFile('./tests/', './stubs/test_provider.stub', 'Test.php');
    }
}
