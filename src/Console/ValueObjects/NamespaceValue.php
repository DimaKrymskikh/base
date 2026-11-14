<?php

namespace Base\Console\ValueObjects;

use Base\Utils\Str;

/**
 * Класс содержит имя и папку для замены в шаблонах.
 */
final readonly class NamespaceValue
{
    public string $name;
    public string $folder;
    
    private function __construct(string|null $namespace)
    {
        // Если параметр команды - полное имя класса - задан через косую черту (слэш, /), заменяем её на обратную косую черту (бэкслэш, \).
        $fullName = mb_ereg_replace('/', '\\', $namespace ?? '');
        
        $chunks = Str::split($fullName, '\\');
        
        $this->name = array_pop($chunks);
        $this->folder = wrapper_implode('\\', $chunks);
        
    }
    
    /**
     * По строке $namespace определяет и возвращает папку файловой системы и имя, задающее название класса.
     * 
     * @param string|null $namespace
     * @return self
     */
    public static function create(string|null $namespace): self
    {
        return new self($namespace);
    }
}
