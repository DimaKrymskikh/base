<?php

namespace Base\Contracts\Reference\Filesystem;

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
     * В противном случае она перезапишет существующий файл, если не установлен флаг FILE_APPEND.
     * Если установлен флаг FILE_APPEND, данные будут добавлены в существующий файл.
     * 
     * @param string $filename Путь к файлу, в который нужно записать данные.
     * @param string $data Данные для записи.
     * @param int $flags
     * @return int|false
     */
    public function filePutContents(string $filename, string $data, int $flags = 0): int|false;
    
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
     * @param string $filename Путь к файлу.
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
    
    /**
     * Функция удаляет файл filename.
     * Функция возвращает true, если выполнилась успешно, или false, если возникла ошибка.
     * 
     * @param string $filename Путь к файлу.
     * @return bool
     */
    public function unlink(string $filename): bool;
}
