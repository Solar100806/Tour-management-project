<?php

class HomeController
{
    public function index()
    {
        include_once PATH_VIEW . "dashboard.php";
    }

    public function error404()
    {
        include_once PATH_VIEW . "404.php";
    }
}
