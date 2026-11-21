<?php

namespace Base\Exceptions\Clock;

use Base\Services\Clock\DateFormat;

class FailDatetimeException extends \LogicException
{
    public function __construct(string $datetime, DateFormat $format)
    {
        parent::__construct(sprintf("Строка '%s' не соответствует дате в формате '%s'.", $datetime, $format->value));
    }
}
