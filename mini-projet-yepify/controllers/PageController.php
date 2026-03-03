<?php 

class PageController {
    public function __construct()
    {
    
    }

    public function home(): void {
       $route = 'home';
       require_once './templates/layout.phtml'; 
    }

    public function tarifs(): void {
        $route = 'nos-tarifs';
        require_once './templates/layout.phtml';
    }

    public function notFound(): void {
        $route = 'notFound';
        require_once './templates/layout.phtml';
    }

    
}