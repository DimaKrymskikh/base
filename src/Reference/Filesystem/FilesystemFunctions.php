<?php

namespace Base\Reference\Filesystem;

use Base\Contracts\Reference\Filesystem\FilesystemFunctionsInterface;

/**
 * Класс, содержащий оболочки над стандартными функциями файловой системы.
 */
final class FilesystemFunctions implements FilesystemFunctionsInterface
{
    /**
     * @inheritDoc
     */
    #[\Override]
    public function fileGetContents(string $filename): string|false
    {
        return file_get_contents($filename);
    }
    
    /**
     * @inheritDoc
     */
    #[\Override]
    public function filePutContents(string $filename, string $data, int $flags = 0): int|false
    {
        return file_put_contents($filename, $data, $flags);
    }
    
    /**
     * @inheritDoc
     */
    #[\Override]
    public function isDir(string $directory): bool
    {
        return is_dir($directory);
    }
    
    /**
     * @inheritDoc
     */
    #[\Override]
    public function isFile(string $filename): bool
    {
        return is_file($filename);
    }
    
    /**
     * @inheritDoc
     */
    #[\Override]
    public function mkdir(string $directory): bool
    {
        return mkdir($directory, 0777, true);
    }
    
    /**
     * @inheritDoc
     */
    #[\Override]
    public function unlink(string $filename): bool
    {
        return unlink($filename);
    }
}
