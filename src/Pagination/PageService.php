<?php

namespace Base\Pagination;

abstract class PageService
{
    public readonly Paginator $paginator;
    
    public function __construct()
    {
        $this->paginator = new Paginator();
    }
}
