<?php

namespace Tests\Services;

use LogicException;
use Base\Container\Container;
use Base\Container\ContainerException;
use Base\Contracts\DB\DBInterface;
use Base\Contracts\DB\DatabaseQueryInterface;
use Base\Services\ServiceManager;
use PHPUnit\Framework\TestCase;

class ServiceManagerTest extends TestCase
{
    private ServiceManager $sm;
    private Container $container;

    public function test_success_getQueriesOrModifiers(): void
    {
        $this->container->set('db', $this->createStub(DBInterface::class));
        $this->sm = new ServiceManager();
        
        $ob = new class() implements DatabaseQueryInterface {};
        
        $this->assertInstanceOf(DatabaseQueryInterface::class, $this->sm->getQueriesOrModifiers($ob::class));
    }

    public function test_fail_getQueriesOrModifiers_fake_db(): void
    {
        $this->expectException(ContainerException::class);
        
        $this->container->set('db', (object) []);
        $this->sm = new ServiceManager();
        
        $ob = new class() implements DatabaseQueryInterface {};
        
        $this->sm->getQueriesOrModifiers($ob::class);
    }

    public function test_fail_getQueriesOrModifiers_without_DatabaseQueryInterface(): void
    {
        $this->expectException(LogicException::class);
        
        $this->container->set('db', $this->createStub(DBInterface::class));
        $this->sm = new ServiceManager();
        
        $ob = new class() {};
        $this->sm->getQueriesOrModifiers($ob::class);
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->container = Container::getInstance();
    }
    
    #[\Override]
    protected function tearDown(): void
    {
        $this->container->flush();
    }
}
