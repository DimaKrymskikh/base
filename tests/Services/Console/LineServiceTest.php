<?php

namespace Tests\Services\Console;

use Base\Services\Console\LineService;
use PHPUnit\Framework\TestCase;

class LineServiceTest extends TestCase
{
    private string $text = 'Test text';
    
    public function test_danger(): void
    {
        $this->assertIsString(LineService::danger($this->text));
    }
    
    public function test_success(): void
    {
        $this->assertIsString(LineService::success($this->text));
    }
    
    public function test_warning(): void
    {
        $this->assertIsString(LineService::warning($this->text));
    }
}
