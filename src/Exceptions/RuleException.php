<?php

namespace Base\Exceptions;

use Base\Contracts\Server\ServerRequestInterface;
use Base\Session\ErrorsSession;

/**
 * Исключение, которое сохраняет ошибку в сессии.
 * Применяется при валидации данных, введённых пользователем.
 */
final class RuleException extends \Exception implements HtmlExceptionInterface
{
    /**
     * Исключение для валидации данных, введённых пользователем.
     * 
     * @param string $attribute
     * @param string $exceptionMessage
     */
    public function __construct(
            private string $attribute,
            private string $exceptionMessage
    ) {
        parent::__construct($this->exceptionMessage);
    }
    
    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function render(ServerRequestInterface $request): void
    {
        ErrorsSession::getInstance()->setErrorMessage($this->attribute, $this->exceptionMessage);
        $request->back();
    }
}
