/* =========================================================================
   Masterpiece — site-wide motion layer for the public pages
   Smooth scroll (Lenis, CDN), reveals, split headings, parallax, 3D tilt,
   counters, magnetic buttons and page-enter transitions.
   Re-applies itself every time the app re-renders a page.
   Everything is skipped under prefers-reduced-motion.
   ========================================================================= */
(function () {
  const app = document.getElementById('app');
  if (!app) return;
  const RM = matchMedia('(prefers-reduced-motion: reduce)');
  const hover = matchMedia('(hover: hover) and (pointer: fine)');
  let io = null, lenis = null;

  /* smooth scroll */
  if (window.Lenis && !RM.matches) {
    try {
      lenis = new Lenis({ lerp: .11, smoothWheel: true, wheelMultiplier: 1 });
      const loop = t => { lenis.raf(t); requestAnimationFrame(loop); };
      requestAnimationFrame(loop);
      new MutationObserver(() => { document.body.classList.contains('modal-open') ? lenis.stop() : lenis.start(); })
        .observe(document.body, { attributes: true, attributeFilter: ['class'] });
    } catch (_) { lenis = null; }
  }
  const preventSmooth = () => document.querySelectorAll('#cmj-chatbot, #cmj-chat-panel, #cmj-chat-messages, .modal-wrap, .modal, .mp-gal-track, .exh-mq, .bell-drop, .nav-links').forEach(n => n.setAttribute('data-lenis-prevent', ''));

  /* split headings into words */
  function split(root) {
    root.querySelectorAll('[data-split]:not([data-split-done])').forEach(h => {
      h.setAttribute('data-split-done', '');
      h.setAttribute('aria-label', h.textContent.trim());
      const words = h.textContent.trim().split(/\s+/);
      h.innerHTML = words.map((w, i) => `<span class="sw" aria-hidden="true"><span style="--i:${i}">${w.replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]))}</span></span>`).join(' ');
    });
  }

  /* counters */
  function count(el) {
    const end = +el.dataset.count; if (!isFinite(end) || el.dataset.counted) return; el.dataset.counted = '1';
    if (RM.matches) { el.textContent = end; return; }
    const t0 = performance.now(), d = 1100;
    const step = now => { const k = Math.min(1, (now - t0) / d); el.textContent = Math.round(end * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(step); };
    requestAnimationFrame(step);
  }

  /* reveals */
  function reveal(root) {
    if (io) io.disconnect();
    const els = root.querySelectorAll('[data-rv], [data-split]');
    if (RM.matches || !('IntersectionObserver' in window)) { els.forEach(el => el.classList.add('in')); root.querySelectorAll('[data-count]').forEach(count); return; }
    io = new IntersectionObserver(list => list.forEach(en => {
      if (!en.isIntersecting) return;
      en.target.classList.add('in'); io.unobserve(en.target);
      en.target.querySelectorAll('[data-count]').forEach(count); if (en.target.dataset.count) count(en.target);
    }), { rootMargin: '0px 0px -6% 0px', threshold: .12 });
    els.forEach((el, i) => {
      if (el.closest('.mp-stage')) { el.classList.add('in'); return; }
      el.classList.add('rv');
      const sib = el.parentElement ? [...el.parentElement.children].filter(c => c.hasAttribute('data-rv')).indexOf(el) : 0;
      el.style.setProperty('--d', Math.max(0, sib) * 70 + 'ms');
      io.observe(el);
    });
  }

  /* parallax */
  let parEls = [];
  function parallax() {
    if (RM.matches || !parEls.length) return;
    const vh = innerHeight;
    parEls.forEach(el => { const r = el.getBoundingClientRect(); if (r.bottom < -100 || r.top > vh + 100) return; const c = r.top + r.height / 2 - vh / 2; el.style.transform = `translate3d(0,${(c * +el.dataset.par).toFixed(1)}px,0)`; });
  }

  /* tilt + magnetic (delegated) */
  let tiltEl = null;
  document.addEventListener('pointermove', ev => {
    if (RM.matches || !hover.matches) return;
    const el = ev.target.closest && ev.target.closest('[data-tilt]');
    if (tiltEl && tiltEl !== el) { tiltEl.style.transform = ''; tiltEl.classList.remove('tilting'); }
    tiltEl = el;
    if (el) {
      const r = el.getBoundingClientRect(), x = (ev.clientX - r.left) / r.width - .5, y = (ev.clientY - r.top) / r.height - .5, m = +(el.dataset.tilt || 8);
      el.classList.add('tilting');
      el.style.transform = `perspective(900px) rotateX(${(-y * m).toFixed(2)}deg) rotateY(${(x * m).toFixed(2)}deg) translateZ(0)`;
      el.style.setProperty('--mx', (x + .5) * 100 + '%'); el.style.setProperty('--my', (y + .5) * 100 + '%');
    }
    const mg = ev.target.closest && ev.target.closest('.mp-magnet');
    document.querySelectorAll('.mp-magnet.pull').forEach(b => { if (b !== mg) { b.style.transform = ''; b.classList.remove('pull'); } });
    if (mg) { const r = mg.getBoundingClientRect(); mg.classList.add('pull'); mg.style.transform = `translate(${((ev.clientX - r.left - r.width / 2) * .18).toFixed(1)}px,${((ev.clientY - r.top - r.height / 2) * .3).toFixed(1)}px)`; }
  }, { passive: true });

  /* nav state */
  const navState = () => { const n = document.getElementById('nav'); if (n) n.classList.toggle('scrolled', scrollY > 10); };
  addEventListener('scroll', () => { navState(); parallax(); }, { passive: true });

  function apply() {
    const main = document.getElementById('main');
    if (!main) return;
    preventSmooth();
    split(main); reveal(main);
    parEls = [...main.querySelectorAll('[data-par]')];
    parallax(); navState();
    if (lenis) lenis.scrollTo(0, { immediate: true });
    if (!RM.matches) { main.classList.remove('pg-enter'); void main.offsetWidth; main.classList.add('pg-enter'); }
  }

  SQ.motion = { refresh() { const m = document.getElementById('main'); if (m) { split(m); m.querySelectorAll('.exh-grid [data-tilt]').forEach(c => c.classList.add('rv', 'in')); } } };
  new MutationObserver(apply).observe(app, { childList: true });
  if (document.getElementById('main')) apply();
  new MutationObserver(preventSmooth).observe(document.body, { childList: true });
})();
