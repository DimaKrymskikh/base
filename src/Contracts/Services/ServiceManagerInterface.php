<?php

namespace Base\Contracts\Services;

use Base\Contracts\DB\DatabaseQueryInterface;

interface ServiceManagerInterface
{
    public function getQueriesOrModifiers(string $className): DatabaseQueryInterface;
}
