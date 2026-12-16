<?php
$specialites = [
    'Design' => 'Création',
    'Développement' => 'Développement',
    'Marketing' => 'Marketing',
    'Global' => 'Profil global',
];
?>
<main class="cvtheque">
  <header class="cvtheque__header">
    <a class="cvtheque__back" href="?url=index">Retour à l’accueil</a>
    <div class="cvtheque__intro">
      <p class="cvtheque__eyebrow">Adopte un étudiant</p>
      <h1>La CVthèque</h1>
      <p>Découvrez les profils, compétences et liens des étudiants de La Manu.</p>
    </div>
    <a class="cvtheque__add" href="?url=ajouterCandidat">Ajouter un candidat</a>
  </header>

  <div class="cvtheque__summary">
    <h2>Tous les profils</h2>
    <p><?= count($students) ?> étudiant<?= count($students) === 1 ? '' : 's' ?></p>
  </div>

  <?php if ($students === []): ?>
    <p class="cvtheque__empty">Aucun étudiant n’est disponible pour le moment.</p>
  <?php else: ?>
    <section class="cvtheque__grid" aria-label="Tous les profils étudiants">
      <?php foreach ($students as $student): ?>
        <?php
        $photo = trim((string) ($student['Photo'] ?? ''));
        if ($photo !== '' && !preg_match('~^https?://~i', $photo)) {
            $photo = $baseUrl . '/' . ltrim($photo, '/');
        }
        $fullName = trim(($student['Prenom'] ?? '') . ' ' . ($student['Nom'] ?? ''));
        $initials = strtoupper(substr($student['Prenom'] ?? '?', 0, 1) . substr($student['Nom'] ?? '', 0, 1));
        ?>
        <article class="cv-card">
          <div class="cv-card__profile">
            <?php if ($photo !== ''): ?>
              <img class="cv-card__photo" src="<?= e($photo) ?>" alt="Photo de <?= e($fullName) ?>" loading="lazy">
            <?php else: ?>
              <div class="cv-card__photo cv-card__photo--fallback" aria-label="Aucune photo disponible"><?= e($initials) ?></div>
            <?php endif; ?>

            <div class="cv-card__identity">
              <p class="cv-card__eyebrow"><?= e($specialites[$student['Specialite']] ?? (string) $student['Specialite']) ?></p>
              <h3><?= e($fullName !== '' ? $fullName : 'Candidat anonyme') ?></h3>
              <p class="cv-card__headline"><?= e((string) ($student['Headline'] ?? '')) ?></p>
            </div>
          </div>

          <div class="cv-card__badges">
            <?php foreach ([$student['Niveau'] ?? null, $student['Contrat'] ?? null] as $badge): ?>
              <?php if ($badge !== null && $badge !== ''): ?>
                <span><?= e((string) $badge) ?></span>
              <?php endif; ?>
            <?php endforeach; ?>
            <span><?= e((string) ($student['Specialite'] ?? '')) ?></span>
          </div>

          <section class="cv-card__section">
            <h4>À propos</h4>
            <p><?= e((string) ($student['Description'] ?? 'Aucune description renseignée.')) ?></p>
          </section>

          <?php if ($student['competences'] !== []): ?>
            <section class="cv-card__section">
              <h4>Compétences</h4>
              <ul class="cv-card__tags">
                <?php foreach ($student['competences'] as $competence): ?>
                  <li><?= e($competence) ?></li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>

          <?php if ($student['logiciels'] !== []): ?>
            <section class="cv-card__section">
              <h4>Outils</h4>
              <ul class="cv-card__tags cv-card__tags--tools">
                <?php foreach ($student['logiciels'] as $logiciel): ?>
                  <li><?= e($logiciel) ?></li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>

          <div class="cv-card__contact">
            <?php if (!empty($student['Email'])): ?>
              <a href="mailto:<?= e((string) $student['Email']) ?>"><?= e((string) $student['Email']) ?></a>
            <?php endif; ?>
            <?php foreach ($student['links'] as $label => $url): ?>
              <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($label) ?></a>
            <?php endforeach; ?>
            <?php foreach ($student['cvLinks'] as $index => $cvLink): ?>
              <?php
              $cvHref = preg_match('~^https?://~i', $cvLink)
                  ? $cvLink
                  : $baseUrl . '/' . ltrim($cvLink, '/');
              ?>
              <a href="<?= e($cvHref) ?>" target="_blank" rel="noopener noreferrer">CV PDF<?= count($student['cvLinks']) > 1 ? ' ' . ($index + 1) : '' ?></a>
            <?php endforeach; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>
