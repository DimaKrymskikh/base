<?php

namespace Tests\Console\Commands\Stubs;

use Base\Console\Commands\Stubs\StubCommand;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;
use PHPUnit\Framework\TestCase;

class StubCommandTest extends TestCase
{
    private FilesystemServiceInterface $filesystemService;

    public function test_success_createFile(): void
    {
        ob_start();
        
        $command = $this->getObject(['test']);
        $this->assertNull($command->execute());
        
        $command2 = $this->getObject(['folder/test']);
        $this->assertNull($command2->execute());
        
        ob_get_clean();
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->filesystemService = $this->createStub(FilesystemServiceInterface::class);
    }
    
    private function getObject(array $args): object
    {
        return new class($args, $this->filesystemService) extends StubCommand
        {
            #[\Override]
            public function execute(): void
            {
                $this->createFile('testPrefix', 'testStubFileFullName', 'testSuffix');
            }
        };
    }
}
