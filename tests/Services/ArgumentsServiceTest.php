<?php

namespace Tests\Services;

use Base\Container\Container;
use Base\Contracts\Server\FilterRequestInterface;
use Base\Contracts\Server\ServerRequestInterface;
use Base\Services\ArgumentsService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Testsupport\Http\Controllers\TestController;
use Testsupport\Services\Http\A;
use Testsupport\Services\Http\B;

class ArgumentsServiceTest extends TestCase
{
    private Container $container;
    
    public static function successProvider(): array
    {
        // $controller, $action, $ctrlArgs, $actionArgs
        return [
            [TestController::class, 'index', [], []],
            [TestController::class, 'create', [], [new A()]],
            [TestController::class, 'store', [], [new A(), new B()]],
            [FakeController::class, 'index', [], []],
            ['', '', [], []],
        ];
    }
    
    #[DataProvider('successProvider')]
    public function test_success(string $controller, string $action, array $ctrlArgs, array $actionArgs): void
    {
        $argumentsService = new ArgumentsService($controller, $action);
        
        $this->assertEqualsCanonicalizing($ctrlArgs, $argumentsService->getCtrlArgs());
        $this->assertEqualsCanonicalizing($actionArgs, $argumentsService->getActionArgs());
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->container = Container::getInstance();
        $this->container->set('config', (object) []);
        $this->container->set('serverRequest', $this->createStubForIntersectionOfInterfaces([FilterRequestInterface::class, ServerRequestInterface::class]));
    }
    
    #[\Override]
    protected function tearDown(): void
    {
        $this->container->flush();
    }
}
