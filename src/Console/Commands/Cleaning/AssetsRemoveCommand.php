<?php

namespace Base\Console\Commands\Cleaning;

use DateTimeImmutable;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;

final class AssetsRemoveCommand extends RemoveCommand
{
    public function __construct(array $commandArgs, FilesystemServiceInterface $filesystemService)
    {
        $this->commandName = 'remove:assets';
        
        parent::__construct($commandArgs, $filesystemService);
    }
    
    /**
     * {@inheritDoc}
     * 
     * @param DateTimeImmutable $data
     * @return string
     */
    #[\Override]
    protected function getFileName(DateTimeImmutable $data): string
    {
        return $this->appUrl.'/'.$this->directory->assets->folder.'/'.$this->directory->assets->file.'-'.$data->format('Y-m-d').'.log';
    }
}
