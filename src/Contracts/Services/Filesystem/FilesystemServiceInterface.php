<?php

namespace Base\Contracts\Services\Filesystem;

/**
 * Интерфейс для работы с файловой системой.
 */
interface FilesystemServiceInterface
{
    /**
     * Создаёт директорию.
     * 
     * @param string $directory
     * @return string
     */
    public function createDir(string $directory): string;
    
    /**
     * Записывает данные в файл.
     * Если путь filename не существует, функция создаст файл.
     * В противном случае будет выброшено исключение.
     * 
     * @param string $filename Путь к файлу.
     * @param string $data
     * @return int|false
     */
    public function createFile(string $filename, string $data): int|false;
    
    /**
     * Считывает содержимое файла в строку.
     * 
     * @param string $filename Путь к файлу.
     * @return string
     */
    public function fileGetContents(string $filename): string;
    
    /**
     * Функция удаляет файл filename.
     * Функция возвращает true, если выполнилась успешно, или false, если возникла ошибка.
     * 
     * @param string $filename Путь к файлу.
     * @return bool
     */
    public function removeFile(string $filename): bool;
}
