<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/helpers/render.php';
require_once __DIR__ . '/../app/helpers/hydrate.php';

use App\Controllers\HomeController;
use App\Controllers\FiltreController;
use App\Controllers\WizardController;

date_default_timezone_set('Europe/Paris');
session_start();

$url = $_GET['url'] ?? 'index';

$homeController   = new HomeController();
$filtreController = new FiltreController();
$wizardController = new WizardController();

match ($url) {
    'index'      => $homeController->index(),
    'pageFiltre' => $filtreController->index(),
    'wizard'     => $wizardController->index(),
    default      => $homeController->pageErreur(),
};