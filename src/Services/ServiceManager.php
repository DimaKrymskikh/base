<?php

namespace Base\Services;

use LogicException;
use Base\Container\Container;
use Base\Container\ContainerException;
use Base\Contracts\DB\DBInterface;
use Base\Contracts\DB\DatabaseQueryInterface;
use Base\Contracts\Services\ServiceManagerInterface;

final class ServiceManager implements ServiceManagerInterface
{
    private readonly Container $container;
    
    public function __construct()
    {
        $this->container = Container::getInstance();
    }
    
    #[\Override]
    public function getQueriesOrModifiers(string $className): DatabaseQueryInterface
    {
        if (! is_subclass_of($className, DatabaseQueryInterface::class, true)) {
            throw new LogicException(sprintf('Класс "%s" не выполняет запросы в базу данных.', $className));
        }
        
        $db = $this->container->get('db');
        
        if (! ($db instanceof DBInterface)) {
            throw new ContainerException('db');
        }
        
        return new $className($db);
    }
}
