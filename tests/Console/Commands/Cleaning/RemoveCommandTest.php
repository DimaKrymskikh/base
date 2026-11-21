<?php

namespace Tests\Console\Commands\Cleaning;

use DateTimeImmutable;
use Base\Console\Commands\Cleaning\RemoveCommand;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;

class RemoveCommandTest extends RemoveCommandCase
{
    public function test_success_execute_true(): void
    {
        $this->filesystemService->method('removeFile')
                ->willReturn(true);
        
        $command = $this->getObject(['2026-11-10', '2026-11-25']);
        
        ob_start();
        
        $this->assertNull($command->execute());
        
        ob_get_clean();
    }

    public function test_success_execute_false(): void
    {
        $this->filesystemService->method('removeFile')
                ->willReturn(false);
        
        $command = $this->getObject(['2026-11-10', '2026-11-25']);
        
        ob_start();
        
        $this->assertNull($command->execute());
        
        ob_get_clean();
    }

    public function test_fail_execute_one_argument(): void
    {
        $this->expectException(\LogicException::class);
        
        $command = $this->getObject(['2026-11-10']);
        
        $command->execute();
    }

    private function getObject(array $args): object
    {
        return new class($args, $this->filesystemService) extends RemoveCommand
        {
            public function __construct(array $commandArgs, FilesystemServiceInterface $filesystemService)
            {
                $this->commandName = 'remove:test';
                parent::__construct($commandArgs, $filesystemService);
            }
            
            #[\Override]
            public function getFileName(DateTimeImmutable $date): string
            {
                return 'testfile';
            }
        };
    }
}
