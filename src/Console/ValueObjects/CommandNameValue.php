<?php

namespace Base\Console\ValueObjects;

use Base\Utils\Str;

/**
 * Содержит операцию и контент консольной команды.
 */
final readonly class CommandNameValue
{
    private const EXCEPTION_MESSAGE = "Команда должна задаваться строкой и иметь символ ':' внутри строки. Например, 'operation:content'.";

    public string $operation;
    public string $content;
    
    private function __construct(string|null $command)
    {
        $options = Str::split($command ?? '', ':');
        
        if (count($options) !== 2) {
            throw new \LogicException(self::EXCEPTION_MESSAGE);
        }
        
        if ($options[0] === '') {
            throw new \LogicException(self::EXCEPTION_MESSAGE);
        }
        
        if ($options[1] === '') {
            throw new \LogicException(self::EXCEPTION_MESSAGE);
        }
        
        [$this->operation, $this->content] = $options;
    }
    
    /**
     * По строке $command определяет операцию и контент консольной команды.
     * 
     * @param string|null $command
     * @return self
     */
    public static function create(string|null $command): self
    {
        return new self($command);
    }
}
