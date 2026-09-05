<?php

namespace Tests\Support;

use Base\Contracts\Server\ServerRequestInterface;
use Base\Support\Options;
use Base\Support\RequestModule;
use PHPUnit\Framework\TestCase;
use Testsupport\config\Config;

class RequestModuleTest extends TestCase
{
    private object $config;
    private ServerRequestInterface $serverRequest;
    private object $db;
    
    public function test_default_config(): void
    {
        $this->config = (new Options(Config::getDefaultConfig($this->db)))->config;

        $this->serverRequest->method('getMethod')->willReturn('get');
        $this->serverRequest->method('getUri')->willReturn('test');
        
        $this->assertEquals((object) [
            'method' => 'get',
            'uri' => 'test',
            'module' => (object) [
                'template' => '/Views/template.php',
                'views_folder' => '/Views/'
            ]
        ], (new RequestModule($this->config, $this->serverRequest))->request);
    }
    
    public function test_config_without_modules(): void
    {
        $this->config = (new Options( Config::getConfigWithoutModules($this->db) ))->config;
        
        $this->serverRequest->method('getMethod')->willReturn('post');
        $this->serverRequest->method('getUri')->willReturn('test');
        
        $this->assertEquals((object) [
            'method' => 'post',
            'uri' => 'test',
            'module' => (object) [
                'template' => '/Views/Layout/template.php',
                'views_folder' => '/Views/',
            ]
        ], (new RequestModule($this->config, $this->serverRequest))->request);
    }
    
    public function test_config_with_modules_case_requestmodule_has_general_options(): void
    {
        $this->config = (new Options( Config::getConfigWithModules($this->db) ))->config;
        
        $this->serverRequest->method('getMethod')->willReturn('put');
        $this->serverRequest->method('getUri')->willReturn('test');
        
        // Модуль имеет общие параметры, т.к. ни один 'pattern' модулей не содержится в uri запроса (uri = 'test')
        $this->assertEquals((object) [
            'method' => 'put',
            'uri' => 'test',
            'module' => (object) [
                'template' => '/Views/template.php',
                'views_folder' => '/Http/Views/',
            ]
        ], (new RequestModule($this->config, $this->serverRequest))->request);
    }
    
    public function test_config_with_modules_case_requestmodule_has_module_options(): void
    {
        $this->config = (new Options( Config::getConfigWithModules($this->db) ))->config;
        
        $this->serverRequest->method('getMethod')->willReturn('delete');
        $this->serverRequest->method('getUri')->willReturn('one/test');
        
        // Модуль имеет параметры модуля
        $this->assertEquals((object) [
            'method' => 'delete',
            'uri' => 'one/test',
            'module' => (object) [
                'template' => '/Views/template.php',
                'views_folder' => '/app/ModuleOne/Views/',
            ]
        ], (new RequestModule($this->config, $this->serverRequest))->request);
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->db = require __DIR__.'/../../config/db.php';
        $this->serverRequest = $this->createStub(ServerRequestInterface::class);
    }
}
