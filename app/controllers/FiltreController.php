<?php

namespace App\Controllers;

use App\Core\Controller;

class FiltreController extends Controller
{
    public function index(): void
    {
        render('Filtre/pageFiltre', [
            'title'      => 'Je découvre',
            'styles'     => ['filtres.css'],
            'scripts'    => ['script.js'],
            'showFooter' => false,
            'categories' => [
                'market' => ['label' => 'Market'],
                'crea'   => ['label' => 'Créa'],
                'dev'    => ['label' => 'Dev'],
            ],
            'contracts'  => ['Stage', 'Alternance', 'Stage + Alternance'],
            'levels'     => ['B1', 'B2'],
        ]);
    }
}