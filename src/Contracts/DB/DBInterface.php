<?php

namespace Base\Contracts\DB;

interface DBInterface
{
    public function execute(string $sql, array $params): void;
    
    public function selectValue(string $sql, array $params): string;
    
    public function selectObject(string $sql, array $params): object;
    
    public function selectObjects(string $sql, array $params): array;
}
