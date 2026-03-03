<?php

class Router
{
    public function __construct() {}

    public function handleRequest()
    {
        if (!isset($_GET["route"]) || $_GET["route"] === "accueil") { 
                $ctrl = new PageController();
                $ctrl->home();
            	} elseif($_GET["route"] === "nos-tarifs") {
                $ctrl = new PageController();
                $ctrl->tarifs();
                } else {
                $ctrl = new PageController();
                $ctrl->notFound();
            }
        }
    }

    ?>