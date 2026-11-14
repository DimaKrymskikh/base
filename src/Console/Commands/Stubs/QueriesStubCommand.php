<?php

namespace Base\Console\Commands\Stubs;

/**
 * Класс консольной команды для создания шаблона запросов в базу данных.
 */
final class QueriesStubCommand extends StubCommand
{
    /**
     * Создаёт шаблон класса запросов.
     * 
     * @return void
     */
    #[\Override]
    public function execute(): void
    {
        $this->createFile('./app/Queries/', './stubs/queries.stub', 'Queries.php');
        $this->createFile('./app/Contracts/Queries/', './stubs/queries.interface.stub', 'QueriesInterface.php');
    }
}
