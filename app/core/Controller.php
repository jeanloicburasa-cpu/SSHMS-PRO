<?php

class Controller
{
    protected function view($view, $data = [])
    {
        extract($data);

        require APP_PATH . "views/" . $view . ".php";
    }
}