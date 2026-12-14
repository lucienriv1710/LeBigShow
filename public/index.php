<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/helpers/render.php';
require_once __DIR__ . '/../app/helpers/hydrate.php';

use App\Controllers\WizardController;

date_default_timezone_set('Europe/Paris');
session_start();

$url = $_GET['url'] ?? 'index';

if ($url === 'wizard') {
    $controller = new WizardController();
    $controller->index();
} elseif ($url === 'pageFiltre') {
    require __DIR__ . '/../app/views/Filtre/pageFiltre.php';
} else {
    require __DIR__ . '/accueil.html';
}