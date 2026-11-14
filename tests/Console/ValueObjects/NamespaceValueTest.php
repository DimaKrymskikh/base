<?php

namespace Tests\Console\ValueObjects;

use Base\Console\ValueObjects\NamespaceValue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NamespaceValueTest extends TestCase
{
    public static function successProvider(): array
    {
        return [
            ['', '', null],
            ['', '', ''],
            ['Name', '', 'Name'],
            ['Name', 'Folder', 'Folder\Name'],
            ['Name', 'Folder', 'Folder/Name'],
            ['Name', 'Folder1\Folder2', 'Folder1/Folder2\Name'],
        ];
    }
    
    #[DataProvider('successProvider')]
    public function test_success(string $name, string $folder, string|null $namespace): void
    {
        $namespaceValue = NamespaceValue::create($namespace);
        
        $this->assertEquals($name, $namespaceValue->name);
        $this->assertEquals($folder, $namespaceValue->folder);
    }
}
