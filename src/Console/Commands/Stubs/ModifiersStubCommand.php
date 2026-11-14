<?php

namespace Base\Console\Commands\Stubs;

/**
 * Класс консольной команды для создания шаблона модификатора.
 */
final class ModifiersStubCommand extends StubCommand
{
    /**
     * Создаёт шаблон класса модификаторов.
     * 
     * @return void
     */
    #[\Override]
    public function execute(): void
    {
        $this->createFile('./app/Modifiers/', './stubs/modifiers.stub', 'Modifiers.php');
        $this->createFile('./app/Contracts/Modifiers/', './stubs/modifiers.interface.stub', 'ModifiersInterface.php');
    }
}
