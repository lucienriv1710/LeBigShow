// ---------- 1. Réglages ----------
const CATEGORIES = {
  market: { label: 'Market', tint: '#CFE6E1' },
  crea:   { label: 'Créa',   tint: '#F3CADF' },
  dev:    { label: 'Dev',    tint: '#D5DEE8' },
};

// ---------- 2. État ----------
const state = { category: 'all', contract: null, level: null, index: 0 };
let candidates = [];   // rempli par l'API PHP

const card = document.getElementById('card');
const prevBtn = document.getElementById('prev');
const nextBtn = document.getElementById('next');

const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const mod = (n, m) => ((n % m) + m) % m;

// ---------- 3. Appel à l'API PHP ----------
// Le filtrage se fait en SQL côté serveur : on envoie seulement les filtres actifs dans l'URL.
async function loadCandidates() {
  const params = new URLSearchParams();
  if (state.category !== 'all') params.set('category', state.category);
  if (state.contract) params.set('contract', state.contract);
  if (state.level) params.set('level', state.level);

  try {
    const response = await fetch(`${API_URL}?${params}`);
    if (!response.ok) throw new Error('Réponse serveur invalide');
    candidates = await response.json();
  } catch (error) {
    candidates = [];
    showMessage('Impossible de charger les candidatures pour le moment.');
    return;
  }
  render();
}

// ---------- 4. Rendu ----------
function tagsHTML(c) {
  return `
    <span class="tag tag--dark">${esc(c.contract)}</span>
    <span class="tag">${esc(c.level)}</span>
    <span class="tag tag--blue">${esc(CATEGORIES[c.category].label)}</span>`;
}

function cardHTML(c) {
  const photo = c.photo
    ? `<img src="${esc(c.photo)}" alt="Photo de ${esc(c.name)}">`
    : `<svg class="mascot" viewBox="0 0 220 220" role="img" aria-label="Illustration de ${esc(c.name)}">
        <g fill="#12100b">
          <ellipse cx="110" cy="134" rx="78" ry="66"/>
          <ellipse cx="68" cy="99" rx="18" ry="24"/>
          <ellipse cx="152" cy="99" rx="18" ry="24"/>
          <path d="M104 68c0-13 12-20 17-32 5 12 15 19 15 32-9-5-22-5-32 0z"/>
        </g>
        <g fill="#fff">
          <ellipse cx="110" cy="136" rx="62" ry="54"/>
        </g>
        <g fill="#12100b">
          <ellipse cx="82" cy="123" rx="18" ry="22"/>
          <ellipse cx="138" cy="123" rx="18" ry="22"/>
          <path d="M99 163l11-11 11 11-11 11z"/>
        </g>
        <g fill="#fff">
          <circle cx="87" cy="118" r="7"/>
          <circle cx="143" cy="118" r="7"/>
        </g>
        <g fill="#12100b">
          <circle cx="89" cy="119" r="3"/>
          <circle cx="141" cy="119" r="3"/>
        </g>
        <path d="M91 168c11 18 29 18 38 0" fill="none" stroke="#12100b" stroke-width="10" stroke-linecap="round"/>
      </svg><span class="card__photo-label">Photo de ${esc(c.name)}</span>`;
  const portfolio = c.portfolio && c.portfolio !== '#'
    ? `<a class="card__cta" href="${esc(c.portfolio)}" target="_blank" rel="noopener">Voir le portfolio</a>`
    : '<span class="card__cta" aria-disabled="true">Portfolio non renseigné</span>';
  return `
    <div class="card__photo">${photo}<div class="card__tags">${tagsHTML(c)}</div></div>
    <div class="card__body">
      <h2 class="card__name">${esc(c.name)}</h2>
      <p class="card__headline">${esc(c.headline)}</p>
      <hr>
      <p class="card__meta"><strong>Compétences</strong>${c.skills.map(esc).join(' · ')}</p>
      <p class="card__meta"><strong>Logiciels</strong>${c.tools.map(esc).join(' · ')}</p>
      ${portfolio}
    </div>`;
}

function peekHTML(c) {
  return `
    <span class="peek__photo" style="background:${CATEGORIES[c.category].tint}"></span>
    <span class="peek__tags">${tagsHTML(c)}</span>
    <span class="peek__name">${esc(c.name)}</span>
    <span class="peek__headline">${esc(c.headline)}</span>`;
}

function showMessage(text) {
  card.className = 'card is-empty';
  card.textContent = text;
  prevBtn.hidden = nextBtn.hidden = true;
}

function render() {
  if (candidates.length === 0) {
    showMessage('Aucune candidature ne correspond à ces filtres.');
    return;
  }

  state.index = mod(state.index, candidates.length);
  card.className = 'card';
  card.innerHTML = cardHTML(candidates[state.index]);

  const hasNeighbours = candidates.length > 1;
  prevBtn.hidden = nextBtn.hidden = !hasNeighbours;
  if (hasNeighbours) {
    prevBtn.innerHTML = peekHTML(candidates[mod(state.index - 1, candidates.length)]);
    nextBtn.innerHTML = peekHTML(candidates[mod(state.index + 1, candidates.length)]);
  }
}

// ---------- 5. Événements ----------
document.querySelectorAll('.pill').forEach((pill) => {
  pill.addEventListener('click', () => {
    const { group, value } = pill.dataset;

    if (group === 'category') {
      state.category = value;
    } else {
      state[group] = state[group] === value ? null : value;   // 2e clic = on retire le filtre
    }
    state.index = 0;

    document.querySelectorAll('.pill').forEach((p) => {
      const g = p.dataset.group;
      const active = (g === 'category' ? state.category : state[g]) === p.dataset.value;
      p.classList.toggle('is-active', active);
      p.setAttribute('aria-pressed', active);
    });

    loadCandidates();   // nouvelle requête vers PHP avec les filtres
  });
});

prevBtn.addEventListener('click', () => { state.index--; render(); });
nextBtn.addEventListener('click', () => { state.index++; render(); });

document.getElementById('random').addEventListener('click', () => {
  const n = candidates.length;
  if (n > 1) { state.index = (state.index + 1 + Math.floor(Math.random() * (n - 1))) % n; render(); }
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'ArrowLeft')  { state.index--; render(); }
  if (e.key === 'ArrowRight') { state.index++; render(); }
});

loadCandidates();