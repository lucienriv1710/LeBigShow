<?php

namespace App\Controllers;

use App\Core\Controller;

class LegalController extends Controller
{
    public function mentionsLegales(): void
    {
        render('Legal/mentions-legales', [
            'title' => 'Mentions légales',
            'styles' => ['legal.css'],
        ]);
    }

    public function confidentialite(): void
    {
        render('Legal/confidentialite', [
            'title' => 'Confidentialité',
            'styles' => ['legal.css'],
        ]);
    }
}
