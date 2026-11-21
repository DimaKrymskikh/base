<?php

namespace Testsupport\config;

class Config
{
    public static function getEmptyConfig(): object
    {
        return (object) [];
    }
    
    public static function getDefaultConfig(object $db): object
    {
        return (object)[
            'app_url' => 'test',
            'app_debug' => true,
            'db' => $db,
        ];
    }
    
    public static function getConfigWithoutModules(object $db): object
    {
        return $config = (object)[
            'app_url' => 'test',
            'template' => '/Views/Layout/template.php',
            'routes_file' => '/../routes/routes.php',
            'error_router' => (object) [
                'controller' => 'App\Controllers\DefaultController',
                'template' => '/Views/Layout/errorTemplate.php',
            ],
            'db' => $db,
        ];
    }
    
    public static function getConfigWithModules(object $db): object
    {
        return $config = (object)[
            'app_url' => 'test',
            'views_folder' => '/Http/Views/',
            'error_router' => (object) [
                'views_folder' => '/Http/Views/error/',
                'action' => 'action',
            ],
            'modules' => [
                'module_one' => (object) [
                    'pattern' => 'one',
                    'views_folder' => '/app/ModuleOne/Views/',
                ],
                'module_two' => (object) [
                    'pattern' => 'two',
                    'views_folder' => '/app/ModuleTwo/Views/',
                    'template' => '/app/ModuleTwo/Views/template.php',
                ],
            ],
            'db' => $db,
        ];
    }
    
    public static function getConfigWithLogs(object $db): object
    {
        return $config = (object)[
            'app_url' => 'test',
            'logs' => (object) [
                'assets' => (object) [
                    'folder' => '/storage/logs/assets',
                    'file' => 'ass',
                ],
                'errors' => (object) [
                    'folder' => '/storage/logs/errors',
                    'file' => 'err',
                ]
            ],
            'db' => $db,
        ];
    }
    
    public static function getConsoleConfig(): object
    {
        return (object) [
            'app_url' => 'test',
            'logs' => (object) [
                'assets' => (object) [
                    'folder' => 'storage/logs/assets',
                    'file' => 'ass',
                ],
                'errors' => (object) [
                    'folder' => 'storage/logs/errors',
                    'file' => 'err',
                ]
            ],
        ];
    }
}
