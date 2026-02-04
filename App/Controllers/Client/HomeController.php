<?php

namespace App\Controllers\Client;

use App\Views\Client\Layouts\Footer;
use App\Views\Client\Layouts\Header;

class HomeController
{
    public static function index()
    {


        Header::render();

        Footer::render();
    }
}
