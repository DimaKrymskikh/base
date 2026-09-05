<?php

namespace Tests\Server;

use Base\Container\Container;
use Base\Contracts\Server\FilterRequestInterface;
use Base\Contracts\Server\ServerRequestInterface;
use Base\Server\BaseFormRequest;
use Base\Session\FlashMessagesSession;
use PHPUnit\Framework\TestCase;

class BaseFormRequestTest extends TestCase
{
    private Container $container;
    private object $formRrequest;

    public function test_success_getData(): void
    {
        $this->assertIsArray( $this->formRrequest->getData() );
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->container = Container::getInstance();
        $this->container->set('serverRequest', $this->createStubForIntersectionOfInterfaces([FilterRequestInterface::class, ServerRequestInterface::class]));
        
        $this->formRrequest = new class() extends BaseFormRequest
        {
            #[\Override]
            protected function putRequstData(): void
            {
                $this->data['a'] = 'A';
                $this->data['b'] = 'B';
            }
        };
    }

    #[\Override]
    protected function tearDown(): void
    {
        FlashMessagesSession::getInstance()->destroy();
    }
}
