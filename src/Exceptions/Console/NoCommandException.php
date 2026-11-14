<?php

namespace Base\Exceptions\Console;

/**
 * Исключение, которое выбрасывается, если менеджер команд запускается без параметров.
 */
final class NoCommandException extends \Exception
{
    /**
     * Менеджер команд запущен без параметров.
     * 
     * @param string $commandsList Список, существующих команд.
     */
    public function __construct(string $commandsList)
    {
        parent::__construct($commandsList);
    }
}
