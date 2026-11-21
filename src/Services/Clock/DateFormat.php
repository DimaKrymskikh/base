<?php

namespace Base\Services\Clock;

/**
 * Форматы дат
 */
enum DateFormat: string
{
    case SQLdate = 'Y-m-d';
    
    case Full = 'H:i:s d.m.Y';
    case Date = 'd.m.Y';
}
