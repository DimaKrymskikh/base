<?php

namespace Base\Services;

use Base\Contracts\Reference\Filesystem\FilesystemFunctionsInterface;
use Base\Utils\Str;
use Psr\Clock\ClockInterface;
use Psr\Log\AbstractLogger;
use Psr\Log\LogLevel;

final class LoggerService extends AbstractLogger
{
    private object $logs;
    private \DateTimeImmutable $now;
    private FilesystemFunctionsInterface $filesystem;

    public function __construct(object $logs, ClockInterface $clock, FilesystemFunctionsInterface $filesystem)
    {
        $this->logs = $logs;
        $this->now = $clock->now();
        $this->filesystem = $filesystem;
    }
    
    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $file = $this->getLogFile($level).'-'.$this->now->format('Y-m-d').'.log';
        
        $text = sprintf(
                "[%s] %s: %s \n\n",
                $this->now->format('Y-m-d H:i:s'),
                $level,
                Str::interpolate($message, $context)
            );
        
        $this->filesystem->filePutContents($file, $text, FILE_APPEND);
    }
    
    /**
     * По уровню ошибки определяет файл журнала.
     * 
     * @param string $level
     * @return string
     */
    private function getLogFile(string $level): string
    {
        return match ($level) {
            LogLevel::INFO => $this->logs->assets->folder.'/'.$this->logs->assets->file,
            default => $this->logs->errors->folder.'/'.$this->logs->errors->file,
        };
    }
}
