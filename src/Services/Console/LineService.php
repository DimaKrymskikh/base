<?php

namespace Base\Services\Console;

final class LineService
{
    public const COLOR_RESET = "\033[0m";
    public const COLOR_RED = "\033[31m";
    public const COLOR_GREEN = "\033[32m";
    public const COLOR_YELLOW = "\033[33m";
    public const COLOR_BLUE = "\033[34m";
    public const COLOR_MAGENTA = "\033[35m";
    public const COLOR_CYAN = "\033[36m";
    public const COLOR_WHITE = "\033[37m";
    
    /**
     * Возвращает строку красного цвета.
     * 
     * @param string $text
     * @return string
     */
    public static function danger(string $text): string
    {
        return self::COLOR_RED.$text.self::COLOR_RESET;
    }
    
    /**
     * Возвращает строку зелёного цвета.
     * 
     * @param string $text
     * @return string
     */
    public static function success(string $text): string
    {
        return self::COLOR_GREEN.$text.self::COLOR_RESET;
    }
    
    /**
     * Возвращает строку жёлтого цвета.
     * 
     * @param string $text
     * @return string
     */
    public static function warning(string $text): string
    {
        return self::COLOR_YELLOW.$text.self::COLOR_RESET;
    }
}
