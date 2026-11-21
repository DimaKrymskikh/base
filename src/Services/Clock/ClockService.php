<?php

namespace Base\Services\Clock;

use DateTimeImmutable;
use Psr\Clock\ClockInterface;

final class ClockService implements ClockInterface
{
    #[\Override]
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}
