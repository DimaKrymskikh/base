<?php

namespace Base\Server;

use Base\Container\Container;
use Base\Contracts\Server\FilterRequestInterface;
use Base\Contracts\Server\ServerRequestInterface;
use Base\Session\FlashMessagesSession;

/**
 * Родительский класс для обработки параметров http-запроса.
 */
abstract class BaseFormRequest
{
    /**
     * Параметры запроса, которые сохраняются в сессии для флеш-сообщений.
     * 
     * @var array
     */
    protected array $data;
    protected FilterRequestInterface & ServerRequestInterface $request;

    public function __construct()
    {
        $this->request = Container::getInstance()->get('serverRequest');
        $this->putRequstData();
        
        $flashMessages = FlashMessagesSession::getInstance();
        
        // Сохраняем $data в сессии.
        array_walk($this->data, fn (mixed $value, string $key) => $flashMessages->setFlashMessage($key, $value));
    }
    
    public function getData(): array
    {
        return $this->data;
    }
    
    protected abstract function putRequstData(): void;
}
