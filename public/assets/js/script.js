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
const stage = document.querySelector('.stage');
const candidateModal = document.getElementById('candidate-modal');

const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const mod = (n, m) => ((n % m) + m) % m;
// ---------- Animations ----------
// Principe : on ne déplace plus les vraies cartes. On crée des "fantômes" (clones) qui jouent
// l'animation, pendant que la vraie carte affiche déjà la nouvelle candidature.
//   - l'ancienne carte du milieu rétrécit et part prendre la place du voisin opposé
//   - le voisin cliqué glisse au centre en grandissant (SANS déformation), puis se fond dans la vraie carte
//   - les nouveaux voisins apparaissent en fondu à la fin
const DURATION = 460;
const EASE = 'cubic-bezier(.2, .75, .25, 1)';
const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let touchStart = null;
let dragState = null;
let swipeAnimating = false;
let animToken = 0;
const running = new Set();   // animations en cours
const ghosts = new Set();    // clones temporaires

function clearDrag() {
  card.classList.remove('is-dragging');
  card.style.removeProperty('--swipe-drag-x');
  card.style.removeProperty('--swipe-drag-rotation');
}

function play(el, keyframes, options = {}) {
  const anim = el.animate(keyframes, { duration: DURATION, easing: EASE, ...options });
  running.add(anim);
  return anim.finished.catch(() => {});   // animation annulée = pas une erreur
}

// Petit fondu d'apparition (changement de filtre, aléatoire)
function popIn(el) {
  if (reduceMotion() || !el.animate) return;
  el.animate([{ offset: 0, opacity: 0, scale: '0.96' }], { duration: 280, easing: EASE, fill: 'backwards' });
}

function makeGhost(el, css) {
  const ghost = el.cloneNode(true);
  ghost.removeAttribute('id');
  ghost.removeAttribute('aria-live');
  ghost.removeAttribute('aria-label');
  ghost.setAttribute('aria-hidden', 'true');
  ghost.setAttribute('inert', '');
  ghost.classList.remove('is-dragging');
  ghost.style.cssText = css;
  ghosts.add(ghost);
  return ghost;
}

function cancelSwipeAnimation() {
  animToken++;
  running.forEach((anim) => anim.cancel());
  running.clear();
  ghosts.forEach((ghost) => ghost.remove());
  ghosts.clear();
  swipeAnimating = false;
  clearDrag();
}

// direction : +1 = candidature suivante, -1 = précédente
// drag : position de la carte si on vient d'un swipe tactile (pour partir de là où le doigt l'a lâchée)
function swipeTo(direction, drag = null) {
  if (swipeAnimating || candidates.length < 2) { clearDrag(); return; }

  if (reduceMotion() || !card.animate) {
    clearDrag();
    state.index = mod(state.index + direction, candidates.length);
    render();
    return;
  }

  const incoming = direction > 0 ? nextBtn : prevBtn;   // le voisin qui vient au centre
  const outgoing = direction > 0 ? prevBtn : nextBtn;   // le voisin de l'autre côté
  const hasPeeks = incoming.offsetParent !== null;      // masqué sur tablette

  // 1. Mesures, AVANT de changer le contenu
  const box = { left: card.offsetLeft, top: card.offsetTop, w: card.offsetWidth, h: card.offsetHeight };
  let slot = box.w * 0.55;   // distance carte du milieu -> place d'un voisin
  let shrink = 0.9;          // taille de la vieille carte quand elle devient voisine
  let grow = 1;              // taille du voisin quand il arrive au centre
  if (hasPeeks) {
    const s = stage.getBoundingClientRect();
    const p = incoming.getBoundingClientRect();
    slot = Math.abs(p.left + p.width / 2 - (s.left + s.width / 2));
    shrink = Math.min(0.95, (incoming.offsetWidth * 0.92) / box.w);
    grow = Math.max(1, Math.min(box.w / incoming.offsetWidth, box.h / incoming.offsetHeight));
  }

  swipeAnimating = true;
  const token = ++animToken;

  // 2. Fantômes : copie de l'ancienne carte + copie du voisin cliqué
  const ghostCard = makeGhost(card,
    `position:absolute;left:${box.left}px;top:${box.top}px;width:${box.w}px;height:${box.h}px;margin:0;z-index:2;pointer-events:none;`);
  stage.insertBefore(ghostCard, card);

  let ghostPeek = null;
  if (hasPeeks) {
    ghostPeek = makeGhost(incoming, 'z-index:3;pointer-events:none;');
    stage.append(ghostPeek);
  }

  // 3. La vraie carte prend tout de suite la nouvelle candidature
  clearDrag();
  state.index = mod(state.index + direction, candidates.length);
  render();

  // 4. Animations (toutes lancées en même temps, décalées par delay)
  const jobs = [];

  // 4a. Ancienne carte : elle part vers la place du voisin opposé en rétrécissant
  const exitTo = { translate: `${-direction * slot}px 0`, rotate: `${-direction * 6}deg`, scale: String(shrink), opacity: 0 };
  const exitFrames = [
    ...(drag ? [{ translate: `${drag.x}px 0`, rotate: `${drag.rot}deg`, opacity: 1 }] : []),
    { opacity: 0.85, offset: 0.45 },
    exitTo,
  ];
  jobs.push(play(ghostCard, exitFrames, { duration: DURATION * 0.8, fill: 'forwards' }));

  // 4b. Voisin cliqué : il glisse au centre, se redresse et grandit (échelle uniforme = pas de déformation), puis s'efface
  if (ghostPeek) {
    const center = `translate(-50%, -50%) translateX(0px) rotate(0deg) scale(${grow})`;
    jobs.push(play(ghostPeek, [
      { transform: center, opacity: 1, offset: 0.6 },
      { transform: center, opacity: 0, offset: 1 },
    ], { duration: DURATION, fill: 'forwards' }));
  }

  // 4c. Vraie carte : apparaît au centre pendant que le fantôme s'efface
  const enterFrom = hasPeeks
    ? { offset: 0, opacity: 0, scale: '0.94' }
    : { offset: 0, opacity: 0, scale: '0.96', translate: `${direction * 60}px 0` };   // tablette : pas de voisins visibles
  jobs.push(play(card, [enterFrom], { duration: DURATION * 0.7, delay: DURATION * 0.35, fill: 'backwards' }));

  // 4d. Nouveaux voisins : fondu d'entrée une fois que tout s'est posé
  [incoming, outgoing].forEach((peek) => {
    if (peek.offsetParent === null) return;
    const from = { offset: 0, opacity: 0, translate: peek === incoming ? `${direction * 70}px 0` : '0px 0px' };
    jobs.push(play(peek, [from], { duration: DURATION * 0.55, delay: DURATION * 0.45, fill: 'backwards' }));
  });

  Promise.all(jobs).then(() => {
    if (token !== animToken) return;   // une autre action a annulé entre-temps
    ghosts.forEach((ghost) => ghost.remove());
    ghosts.clear();
    running.clear();
    swipeAnimating = false;
  });
}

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
  popIn(card);
}

// ---------- 4. Rendu ----------
function tagsHTML(c) {
  return `
    <span class="tag">${esc(c.level)}</span>
    <span class="tag tag--blue">${esc(CATEGORIES[c.category].label)}</span>`;
}

function cardHTML(c) {
  const phone = c.phone
    ? `<a href="tel:${esc(c.phone.replace(/[^\d+]/g, ''))}">${esc(c.phone)}</a>`
    : '<span class="card__contact-empty">Téléphone non renseigné</span>';
  const email = c.email
    ? `<a href="mailto:${esc(c.email)}">${esc(c.email)}</a>`
    : '<span class="card__contact-empty">E-mail non renseigné</span>';
  const contactPanelId = `candidate-contact-${esc(c.id)}`;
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
    <div class="card__contact">
      <button class="card__contact-toggle" type="button" aria-label="Afficher les coordonnées de ${esc(c.name)}" aria-expanded="false" aria-controls="${contactPanelId}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M3 7.5V6a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v1.5"/>
          <path d="M3 9h18l-1.6 9.2a2 2 0 0 1-2 1.8H6.6a2 2 0 0 1-2-1.8L3 9Z"/>
        </svg>
      </button>
      <div class="card__contact-panel" id="${contactPanelId}" role="region" aria-label="Coordonnées de ${esc(c.name)}" hidden>
        <strong>Contacter ${esc(c.name)}</strong>
        ${phone}
        ${email}
      </div>
    </div>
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
  const photo = c.photo
    ? `<img class="peek__photo-image" src="${esc(c.photo)}" alt="" loading="lazy">`
    : '';
  return `
    <span class="peek__photo" style="background:${CATEGORIES[c.category].tint}">${photo}</span>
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
  const contactToggle = card.querySelector('.card__contact-toggle');
  const contactPanel = card.querySelector('.card__contact-panel');
  contactToggle?.addEventListener('click', () => {
    const expanded = contactToggle.getAttribute('aria-expanded') === 'true';
    contactToggle.setAttribute('aria-expanded', String(!expanded));
    contactPanel.hidden = expanded;
  });

  const hasNeighbours = candidates.length > 1;
  prevBtn.hidden = nextBtn.hidden = !hasNeighbours;
  if (hasNeighbours) {
    prevBtn.innerHTML = peekHTML(candidates[mod(state.index - 1, candidates.length)]);
    nextBtn.innerHTML = peekHTML(candidates[mod(state.index + 1, candidates.length)]);
  }
}

function openCandidateModal(candidate) {
  if (!candidateModal) return;
  candidateModal.querySelector('#candidate-modal-title').textContent = candidate.name;
  candidateModal.querySelector('.candidate-modal__description').textContent =
    candidate.description || candidate.headline || 'Aucune description renseignée.';

  const links = candidateModal.querySelector('.candidate-modal__links');
  links.innerHTML = '';
  if (candidate.github) {
    links.insertAdjacentHTML('beforeend', `<a href="${esc(candidate.github)}" target="_blank" rel="noopener">GitHub</a>`);
  }
  if (candidate.linkedin) {
    links.insertAdjacentHTML('beforeend', `<a href="${esc(candidate.linkedin)}" target="_blank" rel="noopener">LinkedIn</a>`);
  }
  if (candidate.portfolio && candidate.portfolio !== '#') {
    links.insertAdjacentHTML('beforeend', `<a href="${esc(candidate.portfolio)}" target="_blank" rel="noopener">Portfolio</a>`);
  }

  links.insertAdjacentHTML('beforeend',
    `<form class="candidate-modal__delete" action="?url=supprimerCandidat" method="post" onsubmit="return confirm('Supprimer ce candidat ?')">
      <input type="hidden" name="id" value="${esc(candidate.id)}">
      <button type="submit">Supprimer</button>
    </form>`);

  candidateModal.hidden = false;
}

card.addEventListener('click', (event) => {
  if (event.target.closest('a, button')) return;
  if (candidates.length > 0) openCandidateModal(candidates[state.index]);
});

candidateModal?.querySelector('.candidate-modal__close').addEventListener('click', () => {
  candidateModal.hidden = true;
});

candidateModal?.addEventListener('click', (event) => {
  if (event.target === candidateModal) candidateModal.hidden = true;
});

stage.addEventListener('touchstart', (event) => {
  if (swipeAnimating || event.touches.length !== 1) {
    touchStart = null;
    dragState = null;
    clearDrag();
    return;
  }

  const touch = event.touches[0];
  touchStart = { x: touch.clientX, y: touch.clientY };
  dragState = null;
}, { passive: true });

stage.addEventListener('touchmove', (event) => {
  if (!touchStart || event.touches.length !== 1) return;

  const touch = event.touches[0];
  const deltaX = touch.clientX - touchStart.x;
  const deltaY = touch.clientY - touchStart.y;

  if (Math.abs(deltaX) < 8 || Math.abs(deltaX) < Math.abs(deltaY)) return;

  const dragX = Math.max(-260, Math.min(260, deltaX));
  const rotation = Math.max(-8, Math.min(8, deltaX / 18));
  dragState = { x: dragX, rot: rotation };
  card.classList.add('is-dragging');
  card.style.setProperty('--swipe-drag-x', `${dragX}px`);
  card.style.setProperty('--swipe-drag-rotation', `${rotation}deg`);
}, { passive: true });

stage.addEventListener('touchend', (event) => {
  const start = touchStart;
  const drag = dragState;
  touchStart = null;
  dragState = null;

  if (!start || event.changedTouches.length !== 1) {
    clearDrag();
    return;
  }

  const touch = event.changedTouches[0];
  const deltaX = touch.clientX - start.x;
  const deltaY = touch.clientY - start.y;

  // Pas assez de mouvement : la carte revient à sa place
  if (Math.abs(deltaX) < 55 || Math.abs(deltaX) < Math.abs(deltaY) * 1.25) {
    clearDrag();
    return;
  }

  swipeTo(deltaX < 0 ? 1 : -1, drag);
}, { passive: true });

stage.addEventListener('touchcancel', () => {
  touchStart = null;
  dragState = null;
  clearDrag();
}, { passive: true });

// ---------- 5. Événements ----------
document.querySelectorAll('.pill').forEach((pill) => {
  pill.addEventListener('click', () => {
    cancelSwipeAnimation();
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

prevBtn.addEventListener('click', () => swipeTo(-1));
nextBtn.addEventListener('click', () => swipeTo(1));

document.getElementById('random').addEventListener('click', () => {
  cancelSwipeAnimation();
  const n = candidates.length;
  if (n > 1) { state.index = (state.index + 1 + Math.floor(Math.random() * (n - 1))) % n; render(); popIn(card); }
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'ArrowLeft')  swipeTo(-1);
  if (e.key === 'ArrowRight') swipeTo(1);
});

loadCandidates();