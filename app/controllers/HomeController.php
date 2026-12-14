<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        render('Home/home', [
            'title'      => 'Accueil',
            'styles'     => ['accueil.css'],
            'showFooter' => false,
        ]);
    }
}