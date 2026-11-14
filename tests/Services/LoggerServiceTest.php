<?php

namespace Tests\Services;

use Base\Contracts\Reference\Filesystem\FilesystemFunctionsInterface;
use Base\Services\LoggerService;
use Psr\Clock\ClockInterface;
use PHPUnit\Framework\TestCase;
use Testsupport\config\Config;

class LoggerServiceTest extends TestCase
{
    private LoggerService $logger;
    private ClockInterface $clock;
    private FilesystemFunctionsInterface $filesystem;

    public function test_info(): void
    {
        $this->assertNull($this->logger->info('текст'));
    }

    public function test_error(): void
    {
        $this->assertNull($this->logger->error('текст'));
    }

    public function test_error_with_context(): void
    {
        $this->assertNull($this->logger->error('текст {name}', ['name' => 'статьи']));
    }

    #[\Override]
    protected function setUp(): void
    {
        $db = require __DIR__.'/../../config/db.php';
        $logs = Config::getConfigWithLogs($db)->logs;
        
        $this->clock = $this->createStub(ClockInterface::class);
        
        $this->filesystem = $this->createStub(FilesystemFunctionsInterface::class);
        
        $this->logger = new LoggerService($logs, $this->clock, $this->filesystem);
    }
}
