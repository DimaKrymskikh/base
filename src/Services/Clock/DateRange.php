<?php

namespace Base\Services\Clock;

use DateInterval;
use DateTimeImmutable;
use Base\Services\Clock\ValueObjects\DatetimeImmutableValue;

final class DateRange
{
    private readonly DateTimeImmutable $origin;
    private readonly DateTimeImmutable $target;
    private readonly DateInterval $interval;
    
    public function __construct(DatetimeImmutableValue $start, DatetimeImmutableValue $end)
    {
        $this->origin = $start->datetime;
        $this->target = $end->datetime;
        
        $this->interval = $this->origin->diff($this->target);
    }
    
    /**
     * Возвращает массив дней интервала, включая концы.
     * 
     * @return DateTimeImmutable[]
     */
    public function getDays(): array
    {
        $days = [$this->origin];
        
        for ($i = 1; $i <= $this->interval->days; $i++) {
            $step = new DateInterval('P'.$i.'D');
            $days[] = $this->origin->add($step);
        }
        
        return $days;
    }
}
