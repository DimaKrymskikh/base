<?php

namespace Tests\Console\Commands\Cleaning;

use Base\Container\Container;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;
use PHPUnit\Framework\TestCase;
use Testsupport\config\Config;

class RemoveCommandCase extends TestCase
{
    protected Container $container;
    protected FilesystemServiceInterface $filesystemService;

    #[\Override]
    protected function setUp(): void
    {
        $config = Config::getConsoleConfig();
        $this->container = Container::getInstance();
        $this->container->set('config', $config);
        
        $this->filesystemService = $this->createStub(FilesystemServiceInterface::class);
    }
    
    #[\Override]
    protected function tearDown(): void
    {
        Container::getInstance()->flush();
    }
}
