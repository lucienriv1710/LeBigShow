<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../App/helpers/render.php';
require_once __DIR__ . '/../App/helpers/hydrate.php';

use App\Controllers\WizardController;

date_default_timezone_set('Europe/Paris');
session_start();

$url = $_GET['url'] ?? 'index';

$wizardController = new WizardController();


match ($url) {
    'dashboard'    => $dashboardController->index(),
    'wizard'       => $wizardController->index(),
    default        => $homeController->pageErreur(),
};