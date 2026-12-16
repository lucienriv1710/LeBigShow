<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/helpers/render.php';
require_once __DIR__ . '/../app/helpers/hydrate.php';

use App\Controllers\CandidatController;
use App\Controllers\CvthequeController;
use App\Controllers\FiltreController;
use App\Controllers\HomeController;
use App\Controllers\LegalController;
use App\Controllers\WizardController;
use App\Models\Database;

date_default_timezone_set('Europe/Paris');
session_start();

$url = $_GET['url'] ?? 'index';

$homeController   = new HomeController();
$filtreController = new FiltreController();
$wizardController = new WizardController();
$candidatController = new CandidatController();
$cvthequeController = new CvthequeController();
$legalController = new LegalController();

match ($url) {
    'index'      => $homeController->index(),
    'pageFiltre' => $filtreController->index(),
    'cvtheque' => $cvthequeController->index(),
    'mentionsLegales' => $legalController->mentionsLegales(),
    'confidentialite' => $legalController->confidentialite(),
    'ajouterCandidat' => $candidatController->create(),
    'sauvegarderCandidat' => $candidatController->store(),
    'supprimerCandidat' => $candidatController->delete(),
    'wizard'     => $wizardController->index(),
    default      => $homeController->pageErreur(),
};