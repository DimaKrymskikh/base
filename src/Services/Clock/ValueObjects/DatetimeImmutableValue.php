<?php

namespace Base\Services\Clock\ValueObjects;

use DateTimeImmutable;
use DateTimeZone;
use Base\Exceptions\Clock\FailDatetimeException;
use Base\Services\Clock\DateFormat;

/**
 * Хранит объект типа DateTimeImmutable.
 */
final readonly class DatetimeImmutableValue
{
    public DateTimeImmutable $datetime;
    
    private function __construct(string|null $datetime, DateFormat $format,  DateTimeZone|null $timezone = null)
    {
        $str = mb_trim($datetime ?? '');
        
        $date = DateTimeImmutable::createFromFormat($format->value, $str, $timezone);
        
        // При переполнении дат DateTimeImmutable::createFromFormat создаст объект даты, не соответствующий строке $datetime,
        // но создаст массив предупреждений и ошибок.
        // Поэтому нужно проверять DateTimeImmutable::getLastErrors(). 
        if ( DateTimeImmutable::getLastErrors() ) {
            throw new FailDatetimeException($str, $format);
        }
        
        $this->datetime = $date;
    }
    
    /**
     * Проверяет, что строка datetime соответствует дате календаря в формате format.
     * Если строка datetime пройдёт проверку, будет создан объект типа DatetimeImmutable.
     * Иначе, будет выброшено исключение FailDatetimeException.
     * 
     * @param string|null $datetime
     * @param DateFormat $format
     * @param DateTimeZone|null $timezone
     * @return self
     */
    public static function create(string|null $datetime, DateFormat $format,  DateTimeZone|null $timezone = null): self
    {
        return new self($datetime, $format, $timezone);
    }
}
