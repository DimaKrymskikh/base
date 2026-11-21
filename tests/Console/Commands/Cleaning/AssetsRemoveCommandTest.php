<?php

namespace Tests\Console\Commands\Cleaning;

use Base\Console\Commands\Cleaning\AssetsRemoveCommand;

class AssetsRemoveCommandTest extends RemoveCommandCase
{
    public function test_success(): void
    {
        $command = new AssetsRemoveCommand(['2026-11-15', '2026-12-03'], $this->filesystemService);
        
        ob_start();
        
        $this->assertNull($command->execute());
        
        ob_get_clean();
    }
}
