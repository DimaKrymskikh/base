<?php

namespace Tests\Container;

use Base\Container\Container;
use Base\Container\NotFoundContainerException;
use PHPUnit\Framework\TestCase;
use Testsupport\Services\Http\A;

class ContainerTest extends TestCase
{
    private Container $container;
    private object $ob;
    private array $arr;
    
    public function test_singleton(): void
    {
        $container = Container::getInstance();
        $this->assertTrue($container === $this->container);
    }

    public function test_checking_the_set_method(): void
    {
        // Добавляется примитив
        $this->container->set('number', 77);
        // Добавляется объект
        $this->container->set('object', $this->ob);
        // Добавляется массив
        $this->container->set('array', $this->arr);
        // Добавляется экземпляр класса
        $this->container->set('class', new A());
        
        $this->assertEquals(77, $this->container->get('number'));
        $this->assertEquals($this->ob, $this->container->get('object'));
        $this->assertEquals($this->arr, $this->container->get('array'));
        $this->assertInstanceOf(A::class, $this->container->get('class'));
    }
    
    public function test_checking_the_bind_method(): void
    {
        // Добавляется примитив
        $this->container->bind('number', fn (): int => 77);
        // Добавляется объект
        $this->container->bind('object', function(): object {
            return $this->ob;
        });
        // Добавляется массив
        $this->container->bind('array', fn (): array => $this->arr);
        // Добавляется экземпляр класса
        $this->container->bind('class', function(): A {
            return new A();
        });
        
        $this->assertEquals(77, $this->container->get('number'));
        $this->assertEquals($this->ob, $this->container->get('object'));
        $this->assertEquals($this->arr, $this->container->get('array'));
        $this->assertInstanceOf(A::class, $this->container->get('class'));
    }
    
    public function test_checking_the_has_method(): void
    {
        // Добавляется массив
        $this->container->set('array', $this->arr);
        // Добавляется экземпляр класса
        $this->container->set('class', new A());
        
        $this->assertFalse($this->container->has('number'));
        $this->assertFalse($this->container->has('object'));
        $this->assertTrue($this->container->has('array'));
        $this->assertTrue($this->container->has('class'));
    }
    
    public function test_checking_the_get_method_without_exception(): void
    {
        // Добавляется массив
        $this->container->set('array', $this->arr);
        // Добавляется экземпляр класса
        $this->container->set('class', new A());
        
        $this->assertEquals($this->arr, $this->container->get('array'));
        $this->assertInstanceOf(A::class, $this->container->get('class'));
    }
    
    public function test_checking_the_get_method_with_NotFoundContainerException(): void
    {
        $this->expectException(NotFoundContainerException::class);
        $this->expectExceptionMessage("Не существует контейнер с ключом 'class'.");
        
        // Добавляется массив
        $this->container->set('array', $this->arr);
        
        $this->assertEquals($this->arr, $this->container->get('class'));
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->container = Container::getInstance();
        
        $this->ob = (object) [
            'key1' => 'a',
            'key2' => 7
        ];
        
        $this->arr = ['a', 'b', 'c'];
    }
    
    #[\Override]
    protected function tearDown(): void
    {
        $this->container->flush();
    }
}
