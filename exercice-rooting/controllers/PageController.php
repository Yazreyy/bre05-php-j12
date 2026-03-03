<?php

class PageController {
    public function __construct()
    {
    
    }

    public function home(): void {
       $route = 'home';
       require_once './templates/layout.phtml'; 
    }

    public function about(): void {
        $route = 'about';
        require_once './templates/layout.phtml';
    }

    public function notFound(): void {
        $route = 'notFound';
        require_once './templates/layout.phtml';
    }

    public function contact() : void {
        $route = 'contact';
        require_once './templates/layout.phtml';
    }
}