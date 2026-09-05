<?php

namespace Tests\Controller;

use ReflectionClass;
use Base\Container\Container;
use Base\Contracts\Server\ServerRequestInterface;
use Base\Controller\BaseHtmlController;
use Base\Reference\Network\NetworkFunctionsInterface;
use Base\Router\ActionOptions;
use PHPUnit\Framework\TestCase;

class BaseHtmlControllerTest extends TestCase
{
    private Container $container;
    private BaseHtmlController $ctrl;
    private ReflectionClass $baseCtrl;
    private ServerRequestInterface $serverRequest;

    public function test_render(): void
    {
        $render = $this->baseCtrl->getMethod('render');
        
        $templateParameters = $this->baseCtrl->getProperty('templateParameters');
        $parameters = $templateParameters->getValue($this->ctrl);
        
        $parameters['key'] = 'value';
        $templateParameters->setValue($this->ctrl, $parameters);
        
        $page = $render->invoke($this->ctrl, 'test.php', [
            'a' => 5,
            'b' => 'x'
        ]);
        
        $this->assertEquals('begin value a=5 b=x end', $page);
    }

    public function test_renderContent(): void
    {
        $renderContent = $this->baseCtrl->getMethod('renderContent');
        
        $page = $renderContent->invoke($this->ctrl, 'testsupport/resources/Views/Html/test.php', [
            'a' => 5,
            'b' => 'x'
        ]);
        
        $this->assertEquals('a=5 b=x', $page);
    }

    public function test_conditionalRender_isAjax_true(): void
    {
        $this->serverRequest->method('isAjax')
                ->willReturn(true);
        
        $conditionalRender = $this->baseCtrl->getMethod('conditionalRender');
        
        $page = $conditionalRender->invoke($this->ctrl, 'test.php', [
            'a' => 5,
            'b' => 'x'
        ]);
        
        $this->assertEquals('a=5 b=x', $page);
    }

    public function test_conditionalRender_isAjax_false(): void
    {
        $this->serverRequest->method('isAjax')
                ->willReturn(false);
        
        $conditionalRender = $this->baseCtrl->getMethod('conditionalRender');
        
        $templateParameters = $this->baseCtrl->getProperty('templateParameters');
        $parameters = $templateParameters->getValue($this->ctrl);
        
        $parameters['key'] = 'value';
        $templateParameters->setValue($this->ctrl, $parameters);
        
        $page = $conditionalRender->invoke($this->ctrl, 'test.php', [
            'a' => 5,
            'b' => 'x'
        ]);
        
        $this->assertEquals('begin value a=5 b=x end', $page);
    }

    public function test_redirect(): void
    {
        $redirect = $this->baseCtrl->getMethod('redirect');
        
        $this->assertNull( $redirect->invoke($this->ctrl, '/base') );
    }

    public function test_getErrors(): void
    {
        $getErrors = $this->baseCtrl->getMethod('getErrors');
        
        $errors = $getErrors->invoke($this->ctrl);
        
        $this->assertIsArray($errors);
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->container = Container::getInstance();
        $this->container->set('action', new ActionOptions('', '', [], 'testsupport/resources/Views/Html/template.php', 'testsupport/resources/Views/Html/'));
        
        $this->serverRequest = $this->createStub(ServerRequestInterface::class);
        $this->container->set('serverRequest', $this->serverRequest);
        
        $this->container->set('networkFunctions', $this->createStub(NetworkFunctionsInterface::class));

        $this->ctrl = new BaseHtmlController();
        $this->baseCtrl = new ReflectionClass(BaseHtmlController::class);
    }
    
    #[\Override]
    protected function tearDown(): void
    {
        $this->container->flush();
    }
}
