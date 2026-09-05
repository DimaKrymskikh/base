<?php

namespace Base\Reference\Network;

/**
 * Класс, содержащий оболочки над сетевыми php-функциями (Network Functions).
 */
final class NetworkFunctions
{
    public function header(string $header, bool $replace = true, int $responseCode = 0): void
    {
        header($header, $replace, $responseCode);
    }
}
