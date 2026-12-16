<script>const API_URL = <?= json_encode($baseUrl . '/api/candidatures.php', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
  <div class="page">

    <?php if (!empty($_SESSION['candidat_success'])): ?>
      <p class="candidate-success"><?= e($_SESSION['candidat_success']) ?></p>
      <?php unset($_SESSION['candidat_success']); ?>
    <?php endif; ?>

    <header class="top">
      <div class="top__left">
        <a class="round-btn" href="?url=index" aria-label="Retour">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
        </a>
        <h1>Je découvre</h1>
      </div>
      <div class="candidate-modal" id="candidate-modal" hidden>
        <div class="candidate-modal__panel" role="dialog" aria-modal="true" aria-labelledby="candidate-modal-title">
          <div class="candidate-modal__top">
            <h2 id="candidate-modal-title"></h2>
            <button class="candidate-modal__close" type="button" aria-label="Fermer">&times;</button>
          </div>
          <p class="candidate-modal__description"></p>
          <div class="candidate-modal__links"></div>
        </div>
      </div>
      <a class="candidate-add" href="?url=ajouterCandidat">Ajouter candidat</a>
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
      <a class="link" href="?url=cvtheque">Voir la CVthèque complète</a>
      <div class="bottom__actions">
        <button class="btn btn--outline" id="random">Aléatoire</button>
        <a class="btn btn--dark" href="mailto:contact@lamanu.fr">Contacter La Manu</a>
      </div>
    </footer>

  </div>