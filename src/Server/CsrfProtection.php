<?php

namespace Base\Server;

use Base\Contracts\Server\FilterRequestInterface;
use Base\Contracts\Server\ServerRequestInterface;

final class CsrfProtection
{
    public function __construct(
            private FilterRequestInterface & ServerRequestInterface $request
    ) {
    }
    
    public function check(): void
    {
        if ($this->request->getMethod() !== 'GET') {
            $token = $this->request->filterInputPost('csrf_token');
            
            if ($token !== $_SESSION['csrf_token']) {
                header($this->request->getProtocol().' 405 Method Not Allowed');
                throw new \Exception('405 Method Not Allowed');
            }
        }
        
        unset($_SESSION['csrf_token']);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
