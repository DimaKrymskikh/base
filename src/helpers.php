<?php

use Base\Container\Container;
use Base\Services\Console\LineService;

if (!function_exists('config')) {
    function config(string $key): mixed
    {
        return Container::getInstance()->get('config')->$key;
    }
}

if (!function_exists('wrapper_implode')) {
    function wrapper_implode(string $separator, array $array): string
    {
        return implode($separator, $array);
    }
}

if (!function_exists('wrapper_in_array')) {
    function wrapper_in_array(mixed $needle, array $haystack): bool
    {
        return in_array($needle, $haystack, true);
    }
}

if (!function_exists('wrapper_class_exists')) {
    function wrapper_class_exists(string $class): bool
    {
        return class_exists($class);
    }
}

if (!function_exists('wrapper_strtr')) {
    function wrapper_strtr(string $string, array $replace): string
    {
        return strtr($string, $replace);
    }
}

if (!function_exists('dangerLine')) {
    /**
     * Возвращает строку красного цвета.
     * 
     * @param string $text
     * @return string
     */
    function dangerLine(string $text): string
    {
        return LineService::danger($text);
    }
}

if (!function_exists('successLine')) {
    /**
     * Возвращает строку зелёного цвета.
     * 
     * @param string $text
     * @return string
     */
    function successLine(string $text): string
    {
        return LineService::success($text);
    }
}

if (!function_exists('warningLine')) {
    /**
     * Возвращает строку жёлтого цвета.
     * 
     * @param string $text
     * @return string
     */
    function warningLine(string $text): string
    {
        return LineService::warning($text);
    }
}
