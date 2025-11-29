<?php

namespace App\Controllers;

class HomeController
{
    public function homeCtl()
    {
        $name = "Administrator";

        require_once __DIR__ . '/../Views/home.php';
    }
}


?>
