<?php

namespace Base\Reference\Network;

interface NetworkFunctionsInterface 
{
    public function header(string $header, bool $replace = true, int $responseCode = 0): void;
}
