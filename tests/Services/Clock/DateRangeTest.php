<?php

namespace Tests\Services\Clock;

use Base\Services\Clock\ValueObjects\DatetimeImmutableValue;
use Base\Services\Clock\DateFormat;
use Base\Services\Clock\DateRange;
use PHPUnit\Framework\TestCase;

class DateRangeTest extends TestCase
{
    public function test_success_getDays_some_days(): void
    {
        $dateRange = new DateRange(
                DatetimeImmutableValue::create('2026-10-26', DateFormat::SQLdate),
                DatetimeImmutableValue::create('2026-11-17', DateFormat::SQLdate)
            ); // 6 + 17
        
        $days = $dateRange->getDays();
        
        $this->assertIsArray($days);
        $this->assertEquals(23, count($days));
    }
    
    public function test_success_getDays_one_day(): void
    {
        $dateRange = new DateRange(
                DatetimeImmutableValue::create('2026-11-17', DateFormat::SQLdate),
                DatetimeImmutableValue::create('2026-11-17', DateFormat::SQLdate)
            );
        
        $days = $dateRange->getDays();
        
        $this->assertIsArray($days);
        $this->assertEquals(1, count($days));
    }
}
