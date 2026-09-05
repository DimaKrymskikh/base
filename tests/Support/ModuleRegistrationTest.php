<?php

namespace Tests\Support;

use Base\Contracts\Constants\DefaultConfig;
use Base\Support\ModuleRegistration;
use Base\Support\Options;
use PHPUnit\Framework\TestCase;
use Testsupport\config\Config;

class ModuleRegistrationTest extends TestCase
{
    private object $db;
    
    public function test_default_config(): void
    {
        $config = (new Options(Config::getDefaultConfig($this->db)))->config;
        
        $this->assertEquals((object) [
            'template' => DefaultConfig::Template->value,
            'views_folder' => DefaultConfig::ViewsFolder->value,
        ], (new ModuleRegistration($config, 'test'))->getRequestModule());
    }
    
    public function test_config_without_modules(): void
    {
        $config = (new Options( Config::getConfigWithoutModules($this->db) ))->config;
        
        $this->assertEquals((object) [
            'template' => '/Views/Layout/template.php',
            'views_folder' => DefaultConfig::ViewsFolder->value,
        ], (new ModuleRegistration($config, 'test'))->getRequestModule());
    }
    
    public function test_config_with_modules(): void
    {
        $config = (new Options( Config::getConfigWithModules($this->db) ))->config;
        
        // Возвращаются общие параметры, т.к. ни один 'pattern' модулей не содержится в uri запроса (uri = 'test')
        $this->assertEquals((object) [
            'template' => DefaultConfig::Template->value,
            'views_folder' => '/Http/Views/',
        ], (new ModuleRegistration($config, 'test'))->getRequestModule());
        
        // Возвращаются параметры модуля и дефолтное значение
        $this->assertEquals((object) [
            'views_folder' => '/app/ModuleOne/Views/',
            'template' => DefaultConfig::Template->value,
        ], (new ModuleRegistration($config, 'one/test'))->getRequestModule());
        
        // Возвращаются параметры модуля
        $this->assertEquals((object) [
            'template' => '/app/ModuleTwo/Views/template.php',
            'views_folder' => '/app/ModuleTwo/Views/',
        ], (new ModuleRegistration($config, 'two/test'))->getRequestModule());
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->db = require __DIR__.'/../../config/db.php';
    }
}
