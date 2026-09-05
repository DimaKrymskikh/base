<?php

namespace Base\Reference\Filesystem;

/**
 * Интерфейс оболочек над стандартными функциями файловой системы.
 */
interface FilesystemFunctionsInterface
{
    /**
     * Считывает содержимое файла в строку.
     * 
     * @param string $filename
     * @return string|false
     */
    public function fileGetContents(string $filename): string|false;
    
    /**
     * Записывает данные в файл.
     * Если путь filename не существует, функция создаст файл.
     * В противном случае она перезапишет существующий файл.
     * 
     * @param string $filename
     * @param string $data
     * @return int|false
     */
    public function filePutContents(string $filename, string $data): int|false;
    
    /**
     * Определяет, указывает ли путь на каталог.
     * 
     * @param string $directory
     * @return bool
     */
    public function isDir(string $directory): bool;
    
    /**
     * Сообщает, ведёт ли путь к файлу.
     * 
     * @param string $filename
     * @return bool
     */
    public function isFile(string $filename): bool;
    
    /**
     * Создаёт директорию.
     * 
     * @param string $directory
     * @return bool
     */
    public function mkdir(string $directory): bool;
}
