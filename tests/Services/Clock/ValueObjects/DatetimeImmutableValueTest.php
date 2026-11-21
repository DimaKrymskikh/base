<?php

namespace Tests\Services\Clock\ValueObjects;

use DateTimeImmutable;
use Base\Exceptions\Clock\FailDatetimeException;
use Base\Services\Clock\DateFormat;
use Base\Services\Clock\ValueObjects\DatetimeImmutableValue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DatetimeImmutableValueTest extends TestCase
{
    public static function successProvider(): array
    {
        return [
            ['2026-11-02', DateFormat::SQLdate],
            [' 2026-12-7 ', DateFormat::SQLdate],
        ];
    }
    
    #[DataProvider('successProvider')]
    public function test_success(string $datetime, DateFormat $format): void
    {
        $this->assertInstanceOf(DateTimeImmutable::class, DatetimeImmutableValue::create($datetime, $format)->datetime);
    }
    
    public static function failProvider(): array
    {
        return [
            [null, DateFormat::SQLdate],
            [' ', DateFormat::SQLdate],
            ['2026-13-02', DateFormat::SQLdate], // Превышен месяц
            ['2026-12-32', DateFormat::SQLdate], // Превышен день
        ];
    }
    
    #[DataProvider('failProvider')]
    public function test_fail(string|null $datetime, DateFormat $format): void
    {
        $this->expectException(FailDatetimeException::class);
        
        DatetimeImmutableValue::create($datetime, $format);
    }
}
