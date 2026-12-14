<?php
// Les boutons de filtres sont générés ici : pour ajouter une catégorie ou un niveau, on modifie ces tableaux.
$categories = [
    'market' => ['label' => 'Market'],
    'crea'   => ['label' => 'Créa'],
    'dev'    => ['label' => 'Dev'],
];
$contracts = ['Stage', 'Alternance'];
$levels    = ['B1', 'B2'];

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Je découvre - CVthèque La Manu</title>
  <?php $publicBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/pageFiltre.php')), '/'); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<<<<<<< HEAD
  <link rel="stylesheet" href="<?= htmlspecialchars($publicBase . '/assets/css/variables.css', ENT_QUOTES, 'UTF-8') ?>?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/variables.css') ?>">
  <link rel="stylesheet" href="<?= htmlspecialchars($publicBase . '/assets/css/filtres.css', ENT_QUOTES, 'UTF-8') ?>?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/filtres.css') ?>">
=======
  <link rel="stylesheet" href="assets/css/style.css">
>>>>>>> d6f8cf0ec06eb122c0f1db4ca99a34a29a0748b3
</head>
<body>
  <div class="page">

    <header class="top">
      <div class="top__left">
        <a class="round-btn" href="#" aria-label="Retour">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
        </a>
        <h1>Je découvre</h1>
      </div>
      <a class="btn btn--outline" href="mailto:contact@lamanu.fr">Contact</a>
    </header>

    <nav class="filters" aria-label="Filtres">
      <div class="filters__group">
        <button class="pill is-active" data-group="category" data-value="all" aria-pressed="true">Tous</button>
        <?php foreach ($categories as $key => $cat): ?>
          <button class="pill pill--dot pill--<?= e($key) ?>" data-group="category" data-value="<?= e($key) ?>" aria-pressed="false"><?= e($cat['label']) ?></button>
        <?php endforeach; ?>
      </div>
      <span class="filters__sep" aria-hidden="true"></span>
      <div class="filters__group">
        <?php foreach ($contracts as $contract): ?>
          <button class="pill pill--line" data-group="contract" data-value="<?= e($contract) ?>" aria-pressed="false"><?= e($contract) ?></button>
        <?php endforeach; ?>
        <?php foreach ($levels as $level): ?>
          <button class="pill pill--line" data-group="level" data-value="<?= e($level) ?>" aria-pressed="false"><?= e($level) ?></button>
        <?php endforeach; ?>
      </div>
    </nav>

    <main class="stage">
      <button class="peek peek--prev" id="prev" aria-label="Voir la candidature précédente" hidden></button>
      <article class="card" id="card" aria-live="polite"></article>
      <button class="peek peek--next" id="next" aria-label="Voir la candidature suivante" hidden></button>
    </main>

    <footer class="bottom">
      <a class="link" href="pageFiltre.php">Voir toute la CVthèque</a>
      <div class="bottom__actions">
        <button class="btn btn--outline" id="random">Aléatoire</button>
        <a class="btn btn--dark" href="mailto:contact@lamanu.fr">Contacter La Manu</a>
      </div>
    </footer>

  </div>

  <script>const API_URL = 'api/candidatures.php';</script>
  <script src="assets/js/script.js"></script>
</body>
</html>