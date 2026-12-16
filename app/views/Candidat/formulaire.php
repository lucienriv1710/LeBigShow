<div class="candidate-page">
  <header class="candidate-header">
    <a class="candidate-back" href="?url=pageFiltre" aria-label="Retour">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M15 5l-7 7 7 7"/>
      </svg>
    </a>
    <h1>Ajouter un candidat</h1>
  </header>

  <?php if (!empty($_SESSION['candidat_erreur'])): ?>
    <p class="candidate-message candidate-message--error"><?= e($_SESSION['candidat_erreur']) ?></p>
    <?php unset($_SESSION['candidat_erreur']); ?>
  <?php endif; ?>

  <form class="candidate-form" action="?url=sauvegarderCandidat" method="post" enctype="multipart/form-data">
    <label>
      Prénom
      <input type="text" name="prenom" required>
    </label>

    <label>
      Nom
      <input type="text" name="nom" required>
    </label>

    <label>
      Email
      <input type="email" name="email" required>
    </label>

    <label>
      Téléphone (facultatif)
      <input type="tel" name="telephone" autocomplete="tel" placeholder="+33 6 12 34 56 78">
    </label>

    <label class="candidate-consent">
      <input type="checkbox" name="telephone_public" value="1">
      J’accepte que mon numéro soit affiché publiquement dans la CVthèque.
    </label>

    <label>
      Photo
      <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
    </label>

    <label>
      Description
      <textarea name="description" rows="4" required></textarea>
    </label>

    <label>
      Compétences, une par ligne
      <textarea name="competences" rows="5" placeholder="PHP&#10;CSS&#10;SQL"></textarea>
    </label>

    <label>
      Logiciels, un par ligne
      <textarea name="logiciels" rows="5" placeholder="VS Code&#10;GitHub&#10;Figma"></textarea>
    </label>

    <div class="candidate-field">
      <span>Pôle</span>
      <div class="candidate-options">
        <label><input type="radio" name="pole" value="Market" required><span>Market</span></label>
        <label><input type="radio" name="pole" value="Créa" required><span>Créa</span></label>
        <label><input type="radio" name="pole" value="Développement" required><span>Dev</span></label>
      </div>
    </div>

    <div class="candidate-field">
      <span>Niveau</span>
      <div class="candidate-options">
        <label><input type="radio" name="niveau" value="B1" required><span>B1</span></label>
        <label><input type="radio" name="niveau" value="B2" required><span>B2</span></label>
      </div>
    </div>

    <label>
      Contrat
      <select name="contrat" required>
        <option value="">Choisir</option>
        <option value="Stage">Stage</option>
        <option value="Alternance">Alternance</option>
        <option value="Stage + Alternance">Stage + Alternance</option>
      </select>
    </label>

    <label>
      GitHub
      <input type="url" name="github" placeholder="https://github.com/...">
    </label>

    <label>
      LinkedIn
      <input type="url" name="linkedin" placeholder="https://linkedin.com/in/...">
    </label>

    <label>
      Portfolio
      <input type="url" name="portfolio" placeholder="https://mon-portfolio.com">
    </label>

    <button class="candidate-submit" type="submit">Ajouter le candidat</button>
  </form>
</div>
