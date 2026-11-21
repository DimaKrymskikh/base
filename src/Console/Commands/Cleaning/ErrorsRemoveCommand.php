<?php

namespace Base\Console\Commands\Cleaning;

use DateTimeImmutable;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;

class ErrorsRemoveCommand extends RemoveCommand
{
    public function __construct(array $commandArgs, FilesystemServiceInterface $filesystemService)
    {
        $this->commandName = 'remove:errors';
        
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
        return $this->appUrl.'/'.$this->directory->errors->folder.'/'.$this->directory->errors->file.'-'.$data->format('Y-m-d').'.log';
    }
}
