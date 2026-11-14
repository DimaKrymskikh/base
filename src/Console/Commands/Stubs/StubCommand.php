<?php

namespace Base\Console\Commands\Stubs;

use Base\Console\ValueObjects\NamespaceValue;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;
use Base\Utils\Str;

/**
 * Абстрактный класс консольной команды для создания шаблонов.
 */
abstract class StubCommand
{
    protected NamespaceValue $fullName;
    protected FilesystemServiceInterface $filesystemService;
    protected string $dir;
    protected string $file;

    public function __construct(array $commandArgs, FilesystemServiceInterface $filesystemService)
    {
        $this->fullName = NamespaceValue::create($commandArgs[0]);
        $this->filesystemService = $filesystemService;
    }
    
    abstract public function execute(): void;
    
    private function modifyFolder(): string
    {
        return $this->fullName->folder ? '\\'.$this->fullName->folder : '';
    }
    
    private function slashDir(): string
    {
        return $this->fullName->folder ? '/' : '';
    }
    
    final protected function createFile(string $prefix, string $stubFileFullName, string $suffix): void
    {
        $this->dir = $this->filesystemService->createDir($prefix.$this->fullName->folder);
        
        $stub = $this->filesystemService->fileGetContents($stubFileFullName);
        
        $translatedStub = Str::interpolate($stub, [
            'namespace' => $this->modifyFolder(),
            'class' => $this->fullName->name,
        ]);
        
        $this->file = $this->dir.$this->slashDir().$this->fullName->name.$suffix;
        $this->filesystemService->createFile($this->file, $translatedStub);
        
        echo successLine("Создан класс $this->file")."\n";
    }
}
