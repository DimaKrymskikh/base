<?php

namespace Tests\Utils;

use Base\Utils\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StrTest extends TestCase
{
    public static function successInterpolateProvider(): array
    {
        return [
            ['Test recording', 'Test recording', []],
            ['Test: one, two', 'Test: {{ a }}, {{ b }}', ['a' => 'one', 'b' => 'two']],
            ['Test: one, two, one', 'Test: {{ a }}, {{ b }}, {{ a }}', ['a' => 'one', 'b' => 'two']],
        ];
    }
    
    #[DataProvider('successInterpolateProvider')]
    public function test_success_interpolate(string $result, string $message, array $context): void
    {
        $this->assertEquals($result, Str::interpolate($message, $context));
    }
    
    public static function successSplitProvider(): array
    {
        return [
            [['a', 'b'], 'a _ b', '_'],
            [['a', 'b', 'c'], 'a\b\c', '\\'],
        ];
    }
    
    #[DataProvider('successSplitProvider')]
    public function test_success_split(array $result, string $str, string $separator): void
    {
        $this->assertEqualsCanonicalizing($result, Str::split($str, $separator));
    }
}
