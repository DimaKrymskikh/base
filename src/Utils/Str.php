<?php

namespace Base\Utils;

/**
 * Класс утил для работы со строками.
 */
final class Str
{
    /**
     * В строке выполняет замену текста '{{ key }}' на значение элемента массива $context с ключом key.
     * 
     * @param string $message Строка, в которой нужно заменить куски текста.
     * @param array $context Правила замены.
     * @return string Преобразованная строка.
     */
    public static function interpolate(string $message, array $context = []): string
    {
        $replace = [];
        
        array_walk($context, function($val, $key) use (&$replace) {
            $replace['{{ '.$key.' }}'] = $val;
        });
        
        return wrapper_strtr($message, $replace);
    }
    
    /**
     * Разбивает строку $str в массив по разделителю $separator.
     * У элементов массива удаляются пробелы по краям.
     * 
     * @param string $str
     * @param string $separator
     * @return array
     */
    public static function split(string $str, string $separator): array
    {
        return array_map('mb_trim', explode($separator, $str));
    }
}
