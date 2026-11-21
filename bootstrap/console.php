<?php

use Base\Container\Container;

/**
 * В этом файле должны быть определены параметры соединения с базой данных
 * Нужно скопировать файл options.example.php в options.php и заменить *
 */
$options = __DIR__.'/../config/options.php';

if(file_exists($options)) {
    require_once $options;
} else {
    exit(dangerLine("Не задан файл config/options.php"));
}

// Получаем параметры конфигурации
$config = require_once __DIR__.'/../config/console.php';

// В конфигурации консольного приложения обязательно должен быть задан url приложения
if(!isset($config->app_url)) {
    exit('В конфигурации не задан url приложения');
}

$container = Container::getInstance();
$container->set('config', $config);
