<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php if ($done): ?>
        <h1>Récap 🎉</h1>
        <ul>
            <?php foreach ($data as $k => $v): ?>
                <li><strong><?= htmlspecialchars($k) ?></strong> : <?= htmlspecialchars($v) ?></li>
            <?php endforeach; ?>
        </ul>
        <!-- Ici : insertion en BDD (PDO) ou envoi de mail -->
        <form method="post"><button name="reset">Recommencer</button></form>

    <?php else: ?>
        <div class="progress">
            <?php for ($i = 1; $i <= $total; $i++): ?>
                <span class="<?= $i <= $step ? 'active' : '' ?>"></span>
            <?php endfor; ?>
        </div>

        <h1>Étape <?= $step ?> / <?= $total ?></h1>

        <form method="post">
            <?php foreach ($steps[$step] as $name => $label): ?>
                <label for="<?= $name ?>"><?= $label ?></label>
                <?php if ($name === 'message'): ?>
                    <textarea id="<?= $name ?>" name="<?= $name ?>"><?= htmlspecialchars($data[$name] ?? '') ?></textarea>
                <?php else: ?>
                    <input id="<?= $name ?>" name="<?= $name ?>"
                        type="<?= $name === 'email' ? 'email' : 'text' ?>"
                        value="<?= htmlspecialchars($data[$name] ?? '') ?>">
                <?php endif; ?>
                <?php if (isset($errors[$name])): ?>
                    <div class="error"><?= $errors[$name] ?></div>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="buttons">
                <?php if ($step > 1): ?>
                    <button name="prev" value="1">← Retour</button>
                <?php else: ?>
                    <span></span>
                <?php endif; ?>
                <button name="next" value="1"><?= $step === $total ? 'Terminer' : 'Suivant →' ?></button>
            </div>
        </form>
    <?php endif; ?>

</body>

</html>