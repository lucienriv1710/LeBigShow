<?php
if (!isset($done, $steps, $data, $step, $total, $errors)) {
    header('Location: ../../../public/index.php?url=wizard');
    exit;
}
$matches = $matches ?? [];
?>
<div class="wizard">
    <?php if ($done || $step === 1): ?>
        <a class="round-btn" href="?url=index" aria-label="Retour">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 5l-7 7 7 7" />
            </svg>
        </a>
    <?php endif; ?>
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

            <section class="matches" aria-labelledby="matches-title">
                <h2 id="matches-title">
                    <?= count($matches) ?> profil<?= count($matches) > 1 ? 's' : '' ?> pour vous
                </h2>

                <?php if ($matches === []): ?>
                    <p class="matches__empty">
                        Aucun profil ne correspond exactement à vos critères.
                        <a href="?url=pageFiltre">Voir toute la CVthèque</a>
                    </p>
                <?php else: ?>
                    <?php foreach ($matches as $match): ?>
                        <article class="match">
                            <h3><?= e($match['Prenom'] . ' ' . $match['Nom']) ?></h3>
                            <p class="match__headline"><?= e($match['Headline']) ?></p>
                            <p class="match__tags">
                                <span><?= e($match['Contrat']) ?></span>
                                <span><?= e($match['Classe']) ?></span>
                                <span><?= e($match['Specialite']) ?></span>
                            </p>
                            <?php if ($match['Portfolio_url'] !== '#'): ?>
                                <a class="match__link" href="<?= e($match['Portfolio_url']) ?>" target="_blank" rel="noopener">Voir le portfolio</a>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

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

                <div class="cards cards--<?= htmlspecialchars($field['layout'], ENT_QUOTES, 'UTF-8') ?> cards--<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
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