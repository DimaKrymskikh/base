<?php

namespace Testsupport\Http\Controllers;

use Testsupport\Services\Http\A;
use Testsupport\Services\Http\B;

class TestController
{
    public function index(): void
    {}
    
    public function create(A $a): void
    {}
    
    public function store(A $a, B $b): void
    {}
}
