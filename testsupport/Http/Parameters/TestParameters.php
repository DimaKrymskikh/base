<?php

namespace Testsupport\Http\Parameters;

use Base\Support\Parameters;
use Testsupport\Services\Http\A;
use Testsupport\Services\Http\B;

class TestParameters extends Parameters
{
    #[\Override]
    protected function getActionArgs(string $action): array
    {
        return match ($action) {
            'create' => [new A()],
            'store' => [new A(), new B()],
            default => []
        };
    }
}
