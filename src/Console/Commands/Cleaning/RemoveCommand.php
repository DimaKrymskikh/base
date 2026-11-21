<?php

namespace Base\Console\Commands\Cleaning;

use DateTimeImmutable;
use Base\Services\Clock\ValueObjects\DatetimeImmutableValue;
use Base\Services\Clock\DateFormat;
use Base\Services\Clock\DateRange;
use Base\Contracts\Services\Filesystem\FilesystemServiceInterface;

abstract class RemoveCommand
{
    protected readonly string $commandName;
    private FilesystemServiceInterface $filesystemService;
    private DateRange $dateRange;
    private DatetimeImmutableValue $start;
    private DatetimeImmutableValue $end;
    protected string $appUrl;
    protected object $directory;

    public function __construct(array $commandArgs, FilesystemServiceInterface $filesystemService)
    {
        if (count($commandArgs) !== 2) {
            throw new \LogicException(sprintf("У команды '%s' должно быть ровно два параметра.", $this->commandName));
        }
        
        $this->appUrl = config('app_url');
        $this->directory = config('logs');
        
        $this->filesystemService = $filesystemService;
        
        [$start, $end] = $commandArgs;
        
        $this->start = DatetimeImmutableValue::create($start, DateFormat::SQLdate);
        $this->end = DatetimeImmutableValue::create($end, DateFormat::SQLdate);
        
        $this->dateRange = new DateRange($this->start, $this->end);
    }
    
    /**
     * Основной метод команды.
     * 
     * @param DateTimeImmutable $data
     * @return void
     */
    final public function execute(): void
    {
        $days = $this->dateRange->getDays();
        
        array_map(fn (DateTimeImmutable $data) => $this->remove($data), $days);
    }
    
    private function remove(DateTimeImmutable $data): void
    {
        $file = $this->getFileName($data);

        if ($this->filesystemService->removeFile($file)) {
            echo successLine("Удалён файл '$file'.\n");
        } else {
            echo warningLine("Файл '$file' не найден.\n");
        }
    }
    
    /**
     * По данным data создаёт и возвращает путь к файлу.
     */
    abstract protected function getFileName(DateTimeImmutable $data): string;
}
