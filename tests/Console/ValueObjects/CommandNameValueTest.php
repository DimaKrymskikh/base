<?php

namespace Tests\Console\ValueObjects;

use Base\Console\ValueObjects\CommandNameValue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CommandNameValueTest extends TestCase
{
    public static function successProvider(): array
    {
        return [
            ['test', 'abc', 'test:abc'],
            ['x', 'y', 'x:y'],
        ];
    }
    
    #[DataProvider('successProvider')]
    public function test_success(string $operation, string $content, string $command): void
    {
        $commandName = CommandNameValue::create($command);
        
        $this->assertEquals($operation, $commandName->operation);
        $this->assertEquals($content, $commandName->content);
    }
    
    public static function failProvider(): array
    {
        return [
            [null],
            [''],
            ['test'],
            ['a:b:c'],
            ['a:'],
            [':c'],
            [':']
        ];
    }
    
    #[DataProvider('failProvider')]
    public function test_fail(string|null $command): void
    {
        $this->expectException(\LogicException::class);
        
        CommandNameValue::create($command);
    }
}
