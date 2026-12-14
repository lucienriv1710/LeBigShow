<!DOCTYPE html>
<html lang="fr">
<head>
    <?php
    $assetBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    $assetBase = $assetBase . '/assets/css/';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adopte un étudiant | <?= htmlspecialchars($title ?? '') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($assetBase . 'variables.css', ENT_QUOTES, 'UTF-8') ?>?v=<?= filemtime(__DIR__ . '/../../public/assets/css/variables.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars($assetBase . 'main.css', ENT_QUOTES, 'UTF-8') ?>?v=<?= filemtime(__DIR__ . '/../../public/assets/css/main.css') ?>">
    <?php if (isset($styles) && is_array($styles)): ?>
        <?php foreach ($styles as $stylesheet): ?>
            <link rel="stylesheet" href="<?= htmlspecialchars($assetBase . ltrim($stylesheet, '/'), ENT_QUOTES, 'UTF-8') ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;600;800&display=swap">
</head>
<body>
    <header>
        <a href="?url=index">Accueil</a>

        <?php if (isset($_SESSION['user'])
            && in_array($_SESSION['user']['role'] ?? '', ['admin', 'employee'], true)): ?>
            <a href="?url=dashboard">Tableau de bord</a>
        <?php endif; ?>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="?url=logout">Se déconnecter</a>
        <?php else: ?>
            <a href="?url=login">Se connecter</a>
        <?php endif; ?>
        <?php if (!isset($_SESSION['user'])): ?>
            <a href="?url=register">Créer un compte</a>
        <?php endif; ?>
    </header>

    <main class="l-main">
        <?= $content ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Le big show</p>
    </footer>
</body>
</html>