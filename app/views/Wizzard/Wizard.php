<?php
if (!isset($done, $steps, $data, $step, $total, $errors)) {
    header('Location: ../../../public/index.php?url=wizard');
    exit;
}
?>
<div class="wizard">
    <form method="post">
        <?php if ($done): ?>

            <ul class="recap">
                <?php foreach ($steps as $stepDefinition): ?>
                    <?php foreach ($stepDefinition['fields'] as $name => $field): ?>
                        <li>
                            <small><?= htmlspecialchars(implode(' ', $stepDefinition['title']), ENT_QUOTES, 'UTF-8') ?></small>
                            <?= htmlspecialchars($field['options'][$data[$name] ?? ''][0] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>

            <button class="btn" type="submit" name="reset" value="1">Recommencer</button>
        <?php else: ?>
            <div class="top">
                <button class="back" type="submit" name="prev" value="1" aria-label="Retour" <?= $step === 1 ? 'hidden' : '' ?>></button>
                <div class="counter"><?= $step ?> / <?= $total ?></div>
            </div>

            <div class="progress">
                <?php for ($index = 1; $index <= $total; $index++): ?>
                    <span class="<?= $index <= $step ? 'active' : '' ?>"></span>
                <?php endfor; ?>
            </div>

            <h1>
                <?= htmlspecialchars($steps[$step]['title'][0], ENT_QUOTES, 'UTF-8') ?>
                <strong><?= htmlspecialchars($steps[$step]['title'][1], ENT_QUOTES, 'UTF-8') ?></strong>
            </h1>

            <?php foreach ($steps[$step]['fields'] as $name => $field): ?>
                <?php if (isset($errors[$name])): ?>
                    <div class="error"><?= htmlspecialchars($errors[$name], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <div class="cards cards--<?= htmlspecialchars($field['layout'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php foreach ($field['options'] as $value => [$title, $subtitle]): ?>
                        <button class="card" type="submit" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>">
                            <div>
                                <strong><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></strong>
                                <span><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <span class="arrow">→</span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </form>
</div>
