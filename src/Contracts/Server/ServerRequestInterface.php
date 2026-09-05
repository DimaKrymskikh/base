<?php

namespace Base\Contracts\Server;

interface ServerRequestInterface
{
    public function getMethod(): string;
    
    public function getUri(): string;
    
    public function getProtocol(): string;
    
    public function getHost(): string;
    
    public function isAjax(): bool;
    
    /**
     * Редирект на исходную страницу.
     * 
     * @return void
     */
    public function back(): void;
}
