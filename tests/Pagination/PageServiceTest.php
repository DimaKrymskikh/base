<?php

namespace Tests\Pagination;

use Base\Pagination\PageService;
use PHPUnit\Framework\TestCase;

class PageServiceTest extends TestCase
{
    public function test_success(): void
    {
        $this->assertInstanceOf(PageService::class, new class () extends PageService{});
    }
}
