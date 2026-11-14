<?php

namespace Base\Console\Tools;

use Base\Console\ValueObjects\CommandNameValue;
use Base\Exceptions\Console\NoCommandException;
use Base\Services\Filesystem\FilesystemService;
use Base\Reference\Filesystem\FilesystemFunctions;

/**
 * Класс, выполняющий консольную команду.
 */
final class Runner
{
    private FilesystemService $filesystemService;
    private CommandNameValue $commandName;
    private array $commandArgs;

    private function __construct(array $argv)
    {
        $this->commandArgs = array_slice($argv, 2);
        
        $this->filesystemService = new FilesystemService(new FilesystemFunctions());
        
        $className = $this->getCommand($argv);
        
        (new $className($this->commandArgs, $this->filesystemService))->execute();
    }
    
    /**
     * По массиву аргументов, переданных скрипту, определяет и выполняет команду.
     * 
     * @param array $argv
     * @return void
     */
    public static function run(array $argv): void
    {
        new self($argv);
    }
    
    private function getCommand(array $argv): string
    {
        $commands = config('commands');
        
        if (count($argv) === 1) {
            throw new NoCommandException($this->commandsList($commands));
        }
        
        $this->commandName = CommandNameValue::create($argv[1]);
        
        if(!array_key_exists($this->commandName->operation, $commands)) {
            throw new \LogicException("Задана не существующая операция '{$this->commandName->operation}'.");
        }
        
        if(!isset($commands[$this->commandName->operation][$this->commandName->content])) {
            throw new \LogicException("Операция '{$this->commandName->operation}' не обрабатывает контент '{$this->commandName->content}'.");
        }
        
        if (count($this->commandArgs) === 0) {
            throw new \LogicException("Не задан параметр команды.");
        }
        
        return $commands[$this->commandName->operation][$this->commandName->content]->className;
    }
    
    private function commandsList(array $commands): string
    {
        $str = successLine("Список существующих команд:")."\n\n";
        foreach ($commands as $operation => $contents) {
            foreach ($contents as $key => $ob ) {
                $str .= warningLine($operation.':'.$key).' '. successLine($ob->description)."\n";
            }
        }
        
        return $str;
    }
}
