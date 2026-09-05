<?php

namespace Base\Support;

use Base\Container\Container;
use Base\Contracts\Server\FilterRequestInterface;
use Base\Contracts\Server\ServerRequestInterface;
use Base\Services\ArgumentsService;
use Base\Services\ServiceManager;

/**
 * Родительский класс для классов, в которых нужно задавать зависимости контроллера и его экшенов.
 */
abstract class Parameters
{
    protected ServiceManager $sm;
    protected object $config;
    protected FilterRequestInterface & ServerRequestInterface $serverRequest;

    public function __construct(
        private ArgumentsService $service,
    ) {
        $container = Container::getInstance();
        
        $this->sm = new ServiceManager();
        
        $this->config = $container->get('config');
        $this->serverRequest = $container->get('serverRequest');
        
        $this->service->setCtrlArgs($this->getCtrlArgs());
        $this->service->setActionArgs($this->getActionArgs($this->service->action));
    }
    
    /**
     * В этом методе должны быть описаны зависимости контроллера, если они есть.
     * 
     * @return array
     */
    protected function getCtrlArgs(): array
    {
        return [];
    }
    
    /**
     * В этом методе должны быть описаны зависимости экшенов, если они есть.
     */
    protected abstract function getActionArgs(string $action): array;
}
