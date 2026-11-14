<?php

namespace Tests\Console\Commands\Stubs;

use Base\Console\Commands\Stubs\TestStubCommand;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;
use PHPUnit\Framework\TestCase;

class TestStubCommandTest extends TestCase
{
    private FilesystemServiceInterface $filesystemService;

    public function test_success(): void
    {
        $command = new TestStubCommand(['test'], $this->filesystemService);
        
        ob_start();
        $this->assertNull($command->execute());
        ob_get_clean();
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->filesystemService = $this->createStub(FilesystemServiceInterface::class);
    }
}
