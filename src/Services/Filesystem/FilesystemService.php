<?php

namespace Base\Services\Filesystem;

use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;
use Base\Contracts\Reference\Filesystem\FilesystemFunctionsInterface;

/**
 * Класс для работы с файловой системой.
 */
final class FilesystemService implements FilesystemServiceInterface
{
    public function __construct(
            private FilesystemFunctionsInterface $filesystem,
    ) {
    }
    
    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function createDir(string $directory): string
    {
        $dir = mb_ereg_replace('\\\\', '/', $directory);
        
        if (!$this->filesystem->isDir($dir)) {
            $this->filesystem->mkdir($dir);
        }
        
        return $dir;
    }
    
    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function createFile(string $filename, string $data): int|false
    {
        if($this->filesystem->isFile($filename)) {
            throw new \LogicException("Файл '$filename' уже существует.");
        }
        
        return $this->filesystem->filePutContents($filename, $data);
    }
    
    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function fileGetContents(string $filename): string
    {
        return $this->filesystem->fileGetContents($filename);
    }
    
    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function removeFile(string $filename): bool
    {
        // Проверяем наличие файла.
        // Без этой проверки при вызове unlink появляется 
        // Warning: unlink(filename): No such file or directory
        if (!$this->filesystem->isFile($filename)) {
            return false;
        }
        
        return $this->filesystem->unlink($filename);
    }
}
