<?php $assets = $baseUrl . '/assets/'; $cssDir = __DIR__ . '/../../public/assets/css/'; $jsDir = __DIR__ . '/../../public/assets/js/'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adopte un étudiant | <?= e($title ?? '') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= $assets ?>css/variables.css?v=<?= filemtime($cssDir . 'variables.css') ?>">
    <link rel="stylesheet" href="<?= $assets ?>css/main.css?v=<?= filemtime($cssDir . 'main.css') ?>">
    <?php foreach ($styles ?? [] as $style): ?>
        <link rel="stylesheet" href="<?= $assets ?>css/<?= e($style) ?>?v=<?= filemtime($cssDir . $style) ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="<?= $assets ?>css/site.css?v=<?= filemtime($cssDir . 'site.css') ?>">
</head>

<body>
    <div class="l-main">
        <header class="site-header">
            <a class="site-header__brand" href="?url=index" aria-label="Adopte un étudiant, accueil">
                <img
                    class="site-header__logo"
                    src="<?= $baseUrl ?>/assets/img/logo-adopte-etudiant.svg?v=<?= filemtime(__DIR__ . '/../../public/assets/img/logo-adopte-etudiant.svg') ?>"
                    alt="Adopte un étudiant">
            </a>
            <a class="site-header__action" href="?url=pageFiltre">Découvrir</a>
        </header>
        <?= $content ?>
    </div>

    <footer class="site-footer" aria-label="Informations légales">
        <a href="?url=mentionsLegales">Mentions légales</a>
        <a href="?url=confidentialite">Confidentialité</a>
    </footer>

    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="<?= $assets ?>js/<?= e($script) ?>?v=<?= filemtime($jsDir . $script) ?>"></script>
    <?php endforeach; ?>
</body>

</html>