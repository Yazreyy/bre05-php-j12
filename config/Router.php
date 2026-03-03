<?php

class Router
{
    public function __construct() {}

    public function handleRequest()
    {
        if (isset($_GET["route"])) {
            if ($_GET["route"] === "a-propos") {
                $ctrl = new PageController();
                $ctrl->about();
            	} else {
                $ctrl = new PageController();
                $ctrl->home();
            	}
                } else {
                $ctrl = new PageController();
                $ctrl->notFound();
            }
        }
    }
    ?>

