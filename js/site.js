/* ============================================================
   Jeans & King — site.js
   Vanilla JS, no dependencies.
   ============================================================ */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ── Smooth scroll ────────────────────────────────────────────
function navigateTo(id) {
  const el = document.getElementById(id);
  if (!el) return;
  window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - 60, behavior: 'smooth' });
  closeMenu();
}

document.addEventListener('click', (e) => {
  const a = e.target.closest('a[href^="#"]');
  if (!a) return;
  const id = a.getAttribute('href').slice(1);
  if (!id) return;
  e.preventDefault();
  navigateTo(id);
});

// ── Nav scroll state ─────────────────────────────────────────
const navEl = document.querySelector('.nav');
if (navEl) {
  const onScroll = () => navEl.classList.toggle('is-scrolled', window.scrollY > 32);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// ── Hamburger menu ───────────────────────────────────────────
const menuOverlay = document.getElementById('js-menu-overlay');
const menuOpen    = document.getElementById('js-menu-open');
const menuClose_btn = document.getElementById('js-menu-close');

function closeMenu() {
  menuOverlay?.classList.remove('is-open');
  document.body.style.overflow = '';
}

if (menuOpen && menuOverlay) {
  menuOpen.addEventListener('click', () => {
    menuOverlay.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  });
  menuClose_btn?.addEventListener('click', closeMenu);
}

// ── Escape key ───────────────────────────────────────────────
document.addEventListener('keydown', (e) => {
  if (e.key !== 'Escape') return;
  closeMenu();
  closeTicket();
});

// ── Scroll-spy ───────────────────────────────────────────────
const SPY_SECTIONS = ['home','about','band','tour','watch','epk','contact'];
const progressDots = document.querySelectorAll('.progress-dot');
const navLinks     = document.querySelectorAll('.nav-link');

function updateScrollSpy() {
  let active = SPY_SECTIONS[0];
  SPY_SECTIONS.forEach(id => {
    const el = document.getElementById(id);
    if (el && el.offsetTop <= window.scrollY + 140) active = id;
  });
  progressDots.forEach(d => d.classList.toggle('is-active', d.dataset.target === active));
  navLinks.forEach(a => a.classList.toggle('is-active', a.getAttribute('href') === `#${active}`));
}

window.addEventListener('scroll', updateScrollSpy, { passive: true });
progressDots.forEach(d => d.addEventListener('click', () => navigateTo(d.dataset.target)));
updateScrollSpy();

// ── Scroll reveals ───────────────────────────────────────────
// Section headers: eyebrow → title → subtitle cascade
document.querySelectorAll('.section-header').forEach(hdr => {
  [['.eyebrow', 0], ['.section-title', 80], ['.section-subtitle', 160]].forEach(([sel, delay]) => {
    const el = hdr.querySelector(sel);
    if (!el) return;
    el.classList.add('reveal');
    el.style.setProperty('--reveal-delay', `${delay}ms`);
  });
});

// CTA section header
document.querySelectorAll('.cta-inner > *').forEach((el, i) => {
  el.classList.add('reveal');
  el.style.setProperty('--reveal-delay', `${i * 80}ms`);
});

// About cards: alternating left/right
document.querySelectorAll('.about-card').forEach((card) => {
  const rev  = card.classList.contains('reverse');
  const img  = card.querySelector('.about-card-img');
  const body = card.querySelector('.about-card-content');
  if (img)  img.classList.add(rev ? 'reveal-right' : 'reveal-left');
  if (body) { body.classList.add(rev ? 'reveal-left' : 'reveal-right'); body.style.setProperty('--reveal-delay', '120ms'); }
});

// Band cards
document.querySelectorAll('.member-card').forEach((card, i) => {
  card.classList.add('reveal');
  card.style.setProperty('--reveal-delay', `${i * 80}ms`);
});

// Tour featured + accordion
const tourFeat = document.querySelector('.tour-featured');
if (tourFeat) tourFeat.classList.add('reveal-scale');
const tourAcc = document.querySelector('.tour-accordion');
if (tourAcc) tourAcc.classList.add('reveal');

// EPK content sections
document.querySelectorAll('.epk-section').forEach((sec, i) => {
  sec.classList.add('reveal-right');
  sec.style.setProperty('--reveal-delay', `${i * 60}ms`);
});
const epkSide = document.querySelector('.epk-side');
if (epkSide) epkSide.classList.add('reveal-left');

// Contact grid
const contactInfo = document.querySelector('.contact-info');
const contactForm = document.querySelector('.contact-form');
if (contactInfo) contactInfo.classList.add('reveal-left');
if (contactForm) contactForm.classList.add('reveal-right');

// Watch
const watchFrame = document.querySelector('.watch-frame');
if (watchFrame) watchFrame.classList.add('reveal-scale');
const watchThumbs_wrap = document.querySelector('.watch-thumbs');
if (watchThumbs_wrap) watchThumbs_wrap.classList.add('reveal');

// Wire up IntersectionObserver
if (!prefersReducedMotion) {
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-in');
      revealObs.unobserve(entry.target);
    });
  }, { threshold: 0.18, rootMargin: '0px 0px -8% 0px' });

  document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
    revealObs.observe(el);
  });
} else {
  document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
    el.classList.add('is-in');
  });
}

// ── Tour accordion ────────────────────────────────────────────
let openAccIdx = 0;
const accItems = document.querySelectorAll('.tour-acc-item');

function setAccordion(idx) {
  accItems.forEach((item, i) => {
    const open = i === idx;
    item.classList.toggle('is-open', open);
    const btn = item.querySelector('.tour-acc-head');
    if (btn) btn.setAttribute('aria-expanded', String(open));
  });
  openAccIdx = idx;
}

accItems.forEach((item, i) => {
  item.querySelector('.tour-acc-head')?.addEventListener('click', () => {
    setAccordion(openAccIdx === i ? -1 : i);
  });
});

// ── Ticket modal ──────────────────────────────────────────────
const ticketOverlay  = document.getElementById('js-ticket-overlay');
const ticketClose_btn  = document.getElementById('js-ticket-close');
const ticketClose2_btn = document.getElementById('js-ticket-close2');

function openTicket(data) {
  if (!ticketOverlay) return;
  ['date','venue','loc','doors','cover','age'].forEach(k => {
    const el = document.getElementById(`js-ticket-${k}`);
    if (el) el.textContent = data[k] || '—';
  });
  const link = document.getElementById('js-ticket-link');
  if (link) {
    if (data.tickets) { link.href = data.tickets; link.style.display = ''; }
    else { link.style.display = 'none'; }
  }
  ticketOverlay.classList.add('is-open');
  document.body.style.overflow = 'hidden';
}

function closeTicket() {
  ticketOverlay?.classList.remove('is-open');
  document.body.style.overflow = '';
}

ticketClose_btn?.addEventListener('click', closeTicket);
ticketClose2_btn?.addEventListener('click', closeTicket);
ticketOverlay?.addEventListener('click', (e) => { if (e.target === ticketOverlay) closeTicket(); });

document.querySelectorAll('.js-ticket-open').forEach(btn => {
  btn.addEventListener('click', () => openTicket({
    date:    btn.dataset.date,
    venue:   btn.dataset.venue,
    loc:     btn.dataset.loc,
    doors:   btn.dataset.doors,
    cover:   btn.dataset.cover,
    age:     btn.dataset.age,
    tickets: btn.dataset.tickets,
  }));
});

// ── Watch thumbnails ──────────────────────────────────────────
const watchThumbs = document.querySelectorAll('.watch-thumb');
const watchImg    = document.getElementById('js-watch-img');
const watchTitle  = document.getElementById('js-watch-title');
const watchStamp  = document.getElementById('js-watch-stamp');

if (watchThumbs.length && watchImg) {
  watchThumbs.forEach(btn => {
    btn.addEventListener('click', () => {
      watchThumbs.forEach(b => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      watchImg.src = btn.dataset.thumb;
      watchImg.alt = btn.dataset.title;
      if (watchTitle) watchTitle.textContent = btn.dataset.title;
      if (watchStamp) watchStamp.textContent = btn.dataset.stamp;
    });
  });
}

// ── Contact form ──────────────────────────────────────────────
const contactFormEl = document.getElementById('js-contact-form');
if (contactFormEl) {
  contactFormEl.addEventListener('submit', (e) => {
    e.preventDefault();
    contactFormEl.innerHTML = `
      <div class="form-success">
        <div class="icon-wrap">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
        </div>
        <h3>Message sent</h3>
        <p>We'll be in touch within 24 hours. Cold beer on standby.</p>
        <div style="margin-top:18px;">
          <button class="btn btn-ghost" id="js-form-reset">Send another</button>
        </div>
      </div>`;
    document.getElementById('js-form-reset')?.addEventListener('click', () => {
      location.reload();
    });
  });
}
