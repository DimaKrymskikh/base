<?php

namespace Base\Services;

/**
 * Класс для внедрения зависимостей в контроллере и его экшенах.
 */
final class ArgumentsService
{
    private array $ctrlArgs;
    private array $actionArgs;
    private readonly string $controller;
    public readonly string $action;

    public function __construct(string $controller, string $action)
    {
        $this->controller = $controller;
        $this->action = $action;
        
        $this->execute();
    }
    
    /**
     * Возвращает массив зависимостей контроллера.
     * 
     * @return array
     */
    public function getCtrlArgs(): array
    {
        return $this->ctrlArgs ?? [];
    }
    
    /**
     * Возвращает массив зависимостей экшена.
     * 
     * @return array
     */
    public function getActionArgs(): array
    {
        return $this->actionArgs ?? [];
    }
    
    /**
     * Задаёт массив зависимостей контроллера.
     * 
     * @param array $arguments
     * @return void
     */
    public function setCtrlArgs(array $arguments): void
    {
        $this->ctrlArgs = $arguments;
    }
    
    /**
     * Задаёт массив зависимостей экшена.
     * 
     * @param array $arguments
     * @return void
     */
    public function setActionArgs(array $arguments): void
    {
        $this->actionArgs = $arguments;
    }
    
    /**
     * Непосредственно задаёт зависимости контроллера и его экшенов.
     * 
     * @return void
     */
    private function execute(): void
    {
        $parametersClass = $this->getParametersClassName($this->controller);
        
        if (wrapper_class_exists($parametersClass)) {
            // Контроллер этого класса задаёт нужные зависимости.
            new $parametersClass($this);
        }
    }
    
    /**
     * По полному имени класса контроллера находит полное имя класса Parameters.
     * Возвращает полное имя класса Parameters.
     * 
     * @param string $controller
     * @return string
     */
    private function getParametersClassName(string $controller): string
    {
        // Заменяется папка.
        $str = mb_ereg_replace('Controllers', 'Parameters', $controller);
        
        // Заменяется суффикс имени класса.
        return mb_ereg_replace('Controller', 'Parameters', $str);
    }
}
