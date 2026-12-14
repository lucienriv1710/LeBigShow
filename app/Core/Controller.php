<?php

namespace App\Core;

class Controller
{
    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    public function pageErreur(): void
    {
        http_response_code(404);
        render('errors/404', ['title' => 'Page non trouvée']);
    }
}