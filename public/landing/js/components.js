/* =========================================================================
   Smart Queue — reusable UI components
   Each function returns an HTML string; in Laravel these become Blade
   components (resources/views/components/*.blade.php).
   ========================================================================= */
(function () {
  const t = (k, v) => SQ.t(k, v);
  const esc = v => String(v == null ? '' : v).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  /* ---------- icons (Lucide-style strokes, inline) ---------- */
  const P = {
    home: 'M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z', calendar: 'M3 6h18v15H3zM3 10h18M8 3v4M16 3v4', ticket: 'M3 7h18v3a2 2 0 0 0 0 4v3H3v-3a2 2 0 0 0 0-4zM14 7v10',
    qr: 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM18 18h3v3h-3zM14 20h2M20 14v2', users: 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8',
    user: 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z', bell: 'M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0',
    clock: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20zM12 6v6l4 2', list: 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01', chart: 'M3 3v18h18M7 16v-4M12 16V8M17 16v-7',
    star: 'm12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z', gift: 'M20 12v10H4V12M2 7h20v5H2zM12 22V7M12 7H7.5a2.5 2.5 0 1 1 0-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 1 0 0-5C13 2 12 7 12 7z',
    sparkles: 'M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9zM19 3v4M21 5h-4M5 17v4M7 19H3', shield: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',
    check: 'M20 6 9 17l-5-5', x: 'M18 6 6 18M6 6l12 12', plus: 'M12 5v14M5 12h14', minus: 'M5 12h14', search: 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM21 21l-4.3-4.3',
    arrow: 'M5 12h14M13 6l6 6-6 6', chevl: 'm15 18-6-6 6-6', chevr: 'm9 18 6-6-6-6', play: 'M6 4l14 8-14 8z', pause: 'M6 4h4v16H6zM14 4h4v16h-4z',
    volume: 'M11 5 6 9H2v6h4l5 4zM15.5 8.5a5 5 0 0 1 0 7M19 5a10 10 0 0 1 0 14', mute: 'M11 5 6 9H2v6h4l5 4zM22 9l-6 6M16 9l6 6',
    mail: 'M3 5h18v14H3zM3 6l9 7 9-7', phone: 'M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z',
    map: 'M12 22s-8-6.5-8-12a8 8 0 1 1 16 0c0 5.5-8 12-8 12zM12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z', logout: 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
    menu: 'M3 6h18M3 12h18M3 18h18', scan: 'M3 7V3h4M17 3h4v4M21 17v4h-4M7 21H3v-4M7 12h10', card: 'M2 5h20v14H2zM2 10h20M6 15h4', megaphone: 'M3 11v3l13 5V6L3 11zM16 8a4 4 0 0 1 0 8M7 15v4h3l-1-4',
    layers: 'm12 2 10 5-10 5L2 7zM2 17l10 5 10-5M2 12l10 5 10-5', eye: 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
    trash: 'M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15', edit: 'M12 20h9M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z', refresh: 'M21 12a9 9 0 1 1-3-6.7L21 8M21 3v5h-5',
    plane: 'M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z',
    shapes: 'M8.3 10a.7.7 0 0 1-.6-1.1l3.7-6a.7.7 0 0 1 1.2 0l3.7 6a.7.7 0 0 1-.6 1.1zM3 14h7v7H3zM17.5 21a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z', zap: 'M13 2 3 14h9l-1 8 10-12h-9z',
    sun: 'M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4', cpu: 'M5 5h14v14H5zM9 9h6v6H9zM9 1v4M15 1v4M9 19v4M15 19v4M1 9h4M1 15h4M19 9h4M19 15h4',
    heart: 'M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z', cog: 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z',
    landmark: 'M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2l8 5H4z', drop: 'M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5S12.5 5 12 2.5C11.5 5 10 7.9 8 9.5S5 13 5 15a7 7 0 0 0 7 7z',
    palette: 'M12 22a10 10 0 1 1 10-10c0 2.8-2.2 4-4 4h-2a2 2 0 0 0-1.5 3.3A1.6 1.6 0 0 1 12 22zM7.5 10.5h.01M12 7.5h.01M16.5 10.5h.01', leaf: 'M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10zM2 21c0-3 1.9-5.4 5.1-6',
    blocks: 'M3 14h7v7H3zM14 14h7v7h-7zM8.5 3h7v7h-7z', coins: 'M9 14a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM18.1 10.4A6 6 0 1 1 10.3 18M7 6h1v4M16.7 13.9l.7.7-2.8 2.8', cart: 'M8 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2zM19 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2zM2 2h3l2.7 12.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6',
    mountain: 'm8 3 4 8 5-5 5 15H2z', book: 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5zM4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5', globe: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20zM2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20',
    facebook: 'M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z', instagram: 'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zM16 11.4A4 4 0 1 1 12.6 8 4 4 0 0 1 16 11.4zM17.5 6.5h.01',
    youtube: 'M2.5 17a24 24 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.6 49.6 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24 24 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.6 49.6 0 0 1-16.2 0A2 2 0 0 1 2.5 17M10 15l5-3-5-3z', xsoc: 'M4 4l16 16M20 4 4 20', linkedin: 'M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2zM4 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4z',
    door: 'M4 21h16M6 21V3h12v18M14 12h.01', info: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20zM12 16v-4M12 8h.01', alert: 'M12 9v4M12 17h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z',
  };
  const icon = (name, cls) => `<svg class="ic ${cls || ''}" viewBox="0 0 24 24" aria-hidden="true"><path d="${P[name] || P.info}"/></svg>`;

  /* ---------- formatting ---------- */
  const locale = () => SQ.lang === 'ar' ? 'ar-JO-u-nu-latn' : 'en-GB';
  const money = v => `${Number(v || 0).toFixed(2)} ${SQ.lang === 'ar' ? 'د.أ' : 'JOD'}`;
  const date = d => { if (!d) return '—'; const x = new Date(d.length === 10 ? d + 'T00:00:00' : d); return x.toLocaleDateString(locale(), { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }); };
  const dateShort = d => { const x = new Date(d.length === 10 ? d + 'T00:00:00' : d); return x.toLocaleDateString(locale(), { day: 'numeric', month: 'short' }); };
  const dateTime = d => { if (!d) return '—'; const x = new Date(d); return x.toLocaleString(locale(), { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' }); };
  const ago = d => { const m = Math.round((Date.now() - new Date(d)) / 60000); if (m < 1) return SQ.lang === 'ar' ? 'الآن' : 'now'; if (m < 60) return SQ.lang === 'ar' ? `قبل ${m} د` : `${m}m ago`; const h = Math.round(m / 60); if (h < 24) return SQ.lang === 'ar' ? `قبل ${h} س` : `${h}h ago`; return dateShort(d); };

  /* ---------- status badges ---------- */
  const badge = (status, prefix) => `<span class="badge st-${esc(status)}">${esc(t((prefix || 's_') + status))}</span>`;

  /* ---------- media with fallback chain: local → official URL → labelled slot ---------- */
  function media(key, alt, cls, opts) {
    const m = SQ.config.media[key] || {};
    const cands = [m.local, m.remote].filter(Boolean);
    const label = SQ.lang === 'ar' ? (m.label_ar || m.label || '') : (m.label || '');
    return `<span class="media ${cls || ''}" data-media="${esc(key)}" data-tone="${esc(m.tone || 'sky')}" title="${esc(m.source || '')}">
      ${cands.length ? `<img src="${esc(cands[0])}" data-next="${esc(cands.slice(1).join('|'))}" alt="${esc(alt || '')}" loading="${opts && opts.eager ? 'eager' : 'lazy'}" decoding="async" onerror="SQ.ui.mediaFail(this)" onload="this.parentNode.classList.add('loaded')">` : ''}
      <span class="media-fb" aria-hidden="true"><small>${icon('eye')}${esc(t('media_slot'))}${label ? ' · ' + esc(label) : ''}</small></span></span>`;
  }
  function mediaFail(img) {
    const next = (img.dataset.next || '').split('|').filter(Boolean);
    if (next.length) { img.dataset.next = next.slice(1).join('|'); img.src = next[0]; }
    else { img.remove(); }
  }

  /* ---------- QR code (real, scannable) ---------- */
  function qr(text, size) {
    let rows;
    try { rows = window.SQQR(text); } catch (e) { rows = null; }
    if (!rows) return `<div class="qr-fallback">${esc(text)}</div>`;
    const n = rows.length, q = 2; let d = '';
    rows.forEach((r, y) => r.forEach((on, x) => { if (on) d += `M${x + q} ${y + q}h1v1h-1z`; }));
    return `<svg class="qr" viewBox="0 0 ${n + q * 2} ${n + q * 2}" width="${size || 180}" height="${size || 180}" role="img" aria-label="QR ${esc(text)}" shape-rendering="crispEdges"><rect width="100%" height="100%" fill="#fff"/><path d="${d}" fill="#1b1530"/></svg>`;
  }

  /* ---------- feedback ---------- */
  function toast(msg, kind) {
    let box = document.getElementById('toasts');
    if (!box) { box = document.createElement('div'); box.id = 'toasts'; box.setAttribute('aria-live', 'polite'); document.body.appendChild(box); }
    const el = document.createElement('div'); el.className = 'toast ' + (kind || '');
    el.innerHTML = `${icon(kind === 'error' ? 'alert' : 'check')}<span></span>`; el.querySelector('span').textContent = msg;
    box.appendChild(el); setTimeout(() => el.classList.add('out'), 3200); setTimeout(() => el.remove(), 3700);
  }
  let lastFocus = null;
  function modal(html, opts) {
    closeModal();
    lastFocus = document.activeElement;
    const wrap = document.createElement('div'); wrap.className = 'modal-wrap'; wrap.id = 'modal';
    wrap.innerHTML = `<div class="modal ${opts && opts.wide ? 'wide' : ''}" role="dialog" aria-modal="true" aria-label="${esc(opts && opts.label || '')}"><button class="icon-btn modal-x" data-close aria-label="${esc(t('close'))}">${icon('x')}</button>${html}</div>`;
    wrap.addEventListener('click', e => { if (e.target === wrap || e.target.closest('[data-close]')) closeModal(); });
    document.body.appendChild(wrap); document.body.classList.add('modal-open');
    requestAnimationFrame(() => { wrap.classList.add('in'); const f = wrap.querySelector('input,select,textarea,button:not(.modal-x)') || wrap.querySelector('button'); f && f.focus(); });
    return wrap;
  }
  function closeModal() { const m = document.getElementById('modal'); if (m) { m.remove(); document.body.classList.remove('modal-open'); lastFocus && lastFocus.focus && lastFocus.focus(); } }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
  function confirmBox(text, onYes, danger) {
    const w = modal(`<h3>${esc(t('are_you_sure'))}</h3><p>${esc(text)}</p><div class="row-end"><button class="btn ghost" data-close>${esc(t('cancel'))}</button><button class="btn ${danger ? 'danger' : 'primary'}" id="cf-yes">${esc(t('confirm'))}</button></div>`);
    w.querySelector('#cf-yes').onclick = () => { closeModal(); onYes(); };
  }

  /* ---------- table with search + pagination ---------- */
  function paginate(rows, page, per) { const total = Math.max(1, Math.ceil(rows.length / per)); page = Math.min(Math.max(1, page), total); return { page, total, rows: rows.slice((page - 1) * per, page * per) }; }
  const pager = (p, id) => p.total <= 1 ? '' : `<nav class="pager" aria-label="pagination"><button class="btn ghost sm" data-page="${id}:${p.page - 1}" ${p.page <= 1 ? 'disabled' : ''}>${icon(SQ.lang === 'ar' ? 'chevr' : 'chevl')}<span class="sr">${esc(t('prev'))}</span></button><span>${esc(t('page_of', { p: p.page, t: p.total }))}</span><button class="btn ghost sm" data-page="${id}:${p.page + 1}" ${p.page >= p.total ? 'disabled' : ''}>${icon(SQ.lang === 'ar' ? 'chevl' : 'chevr')}<span class="sr">${esc(t('next'))}</span></button></nav>`;
  const empty = (msg, ic) => `<div class="empty">${icon(ic || 'sparkles')}<p>${esc(msg)}</p></div>`;
  const statCard = (label, value, ic, sub) => `<div class="stat">${icon(ic)}<div><b data-count="${esc(value)}">${esc(value)}</b><span>${esc(label)}</span>${sub ? `<small>${esc(sub)}</small>` : ''}</div></div>`;
  const demoTag = (k) => `<span class="demo-tag">${icon('info')}${esc(t(k || 'demo'))}</span>`;

  /* ---------- layouts ---------- */
  const langSwitch = () => `<div class="lang" role="group" aria-label="Language"><button data-lang="ar" class="${SQ.lang === 'ar' ? 'on' : ''}" lang="ar">العربية</button><span>|</span><button data-lang="en" class="${SQ.lang === 'en' ? 'on' : ''}" lang="en">English</button></div>`;
  function bell() {
    const S = SQ.store, n = S.unread(), list = S.myNotifications().slice(0, 5);
    return `<div class="bell-wrap"><button class="icon-btn bell" id="bell-btn" aria-haspopup="true" aria-expanded="false" aria-label="${esc(t('notifications'))}">${icon('bell')}${n ? `<i class="dot">${n}</i>` : ''}</button>
      <div class="bell-drop" id="bell-drop" hidden><header><b>${esc(t('notifications'))}</b>${n ? `<button class="link" data-act="read-all">${esc(t('mark_all'))}</button>` : ''}</header>
      ${list.length ? list.map(x => `<button class="notif ${x.read_at ? '' : 'unread'}" data-act="read" data-id="${x.id}"><b>${esc(SQ.tf(x, 'title'))}</b><span>${esc(SQ.tf(x, 'message'))}</span><small>${esc(ago(x.created_at))}</small></button>`).join('') : `<p class="muted pad">${esc(t('notif_empty'))}</p>`}
      <a class="see-all" href="#${roleHome(S.me())}-notifications">${esc(t('see_all'))}</a></div></div>`;
  }
  const roleHome = u => !u ? 'login' : u.role === 'admin' ? 'admin' : u.role === 'staff' ? 'staff' : 'visitor';
  const brand = () => `<a class="brand" href="#home" aria-label="Smart Queue home"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span><span><b>${esc(t('brand'))}</b><small>${esc(t('brand_sub'))}</small></span></a>`;

  function navbar(route) {
    const me = null;
    const links = [['about', 'nav_about'], ['exhibitions', 'nav_exhibitions'], ['plan', 'nav_plan'], ['tickets', 'nav_tickets'], ['contact', 'nav_contact']];
    return `<header class="nav ${route === 'home' ? 'on-story' : ''}" id="nav"><div class="nav-in">${brand()}
      <nav class="nav-links" id="nav-links" aria-label="Main">${links.map(([r, k]) => `<a href="#${r}" class="${route === r ? 'on' : ''}">${esc(t(k))}</a>`).join('')}</nav>
      <div class="nav-tools">${langSwitch()}${me ? bell() : ''}
        ${me ? `<a class="btn sm ghost" href="#${roleHome(me)}">${icon('user')}<span class="hide-sm">${esc(t('nav_dashboard'))}</span></a>` : `<a class="nav-login hide-sm" href="#login">${esc(t('nav_login'))}</a>`}
        <a class="btn sm primary hide-xs" href="#book">${esc(t('nav_book'))}</a>
        <button class="icon-btn menu-btn" id="menu-btn" aria-expanded="false" aria-controls="nav-links" aria-label="${esc(t('nav_menu'))}">${icon('menu')}</button></div></div></header>`;
  }
  function footer() {
    const M = SQ.config.museum, ar = SQ.lang === 'ar';
    const soc = [['facebook', M.social.facebook], ['instagram', M.social.instagram], ['youtube', M.social.youtube], ['xsoc', M.social.x], ['linkedin', M.social.linkedin]];
    return `<footer class="footer"><div class="foot-in">
      <div>${brand()}<p class="muted">${esc(t('s9_project'))}</p><p class="tagline">${esc(t('tagline'))}</p></div>
      <div><h4>${esc(t('nav_contact'))}</h4><p>${icon('phone')}<span dir="ltr">${esc(M.phone)}</span></p><p>${icon('map')}${esc(ar ? M.address_ar : M.address_en)}</p><p>${icon('globe')}<a href="${M.website}" target="_blank" rel="noopener">cmj.jo</a></p></div>
      <div><h4>${esc(t('nav_plan'))}</h4><a href="#plan">${esc(t('hours_title'))}</a><a href="#tickets">${esc(t('nav_tickets'))}</a><a href="#faq">${esc(t('nav_faq'))}</a><a href="#staff-register">${esc(t('staff_link'))}</a></div>
      <div><h4>${esc(t('follow'))}</h4><div class="socials">${soc.map(([i, u]) => `<a href="${u}" target="_blank" rel="noopener" aria-label="${i}">${icon(i)}</a>`).join('')}</div></div>
    </div><div class="foot-base"><span>${esc(t('demo_label'))}</span><span>Museum data: cmj.jo · 2026</span></div></footer>`;
  }
  function dashLayout(role, route, title, body, actions) {
    const me = SQ.store.me();
    const menus = {
      visitor: [['visitor', 'home', 'nav_dashboard'], ['book', 'calendar', 'book_now'], ['visitor-bookings', 'ticket', 'my_bookings'], ['visitor-queue', 'clock', 'live_queue'], ['visitor-passport', 'star', 'passport'], ['visitor-review', 'edit', 'submit_review'], ['visitor-notifications', 'bell', 'notifications'], ['visitor-profile', 'user', 'my_profile']],
      staff: [['staff', 'home', 'staff_dash'], ['staff-scan', 'scan', 'scanner'], ['staff-queue', 'users', 'queue'], ['staff-notifications', 'bell', 'notifications'], ['staff-profile', 'user', 'my_profile']],
      admin: [['admin', 'chart', 'admin_dash'], ['admin-bookings', 'ticket', 'bookings'], ['admin-queue', 'clock', 'queue_monitor'], ['admin-slots', 'calendar', 'time_slots'], ['admin-tickets', 'card', 'ticket_types'], ['admin-payments', 'coins', 'payments'], ['admin-users', 'users', 'users'], ['admin-staff', 'shield', 'staff_approvals'], ['admin-reviews', 'star', 'reviews'], ['admin-rewards', 'gift', 'rewards_admin'], ['admin-campaigns', 'megaphone', 'campaigns'], ['admin-ai', 'sparkles', 'ai_studio'], ['admin-notifications', 'bell', 'notifications'], ['admin-profile', 'user', 'my_profile']],
    };
    const pend = role === 'admin' ? SQ.store.get().users.filter(u => u.role === 'staff' && u.status === 'pending').length : 0;
    return `<div class="dash dash-${role}"><aside class="side" id="side"><div class="side-top">${brand()}</div><nav aria-label="${esc(role)}">
      ${menus[role].map(([r, ic, k]) => `<a href="#${r}" class="${route === r ? 'on' : ''}">${icon(ic)}<span>${esc(t(k))}</span>${r === 'admin-staff' && pend ? `<i class="dot">${pend}</i>` : ''}</a>`).join('')}</nav>
      <div class="side-foot"><a href="#home">${icon('home')}<span>${esc(t('nav_home'))}</span></a><button data-act="logout">${icon('logout')}<span>${esc(t('nav_logout'))}</span></button></div></aside>
      <div class="dash-main"><header class="topbar"><button class="icon-btn side-btn" id="side-btn" aria-label="${esc(t('nav_menu'))}">${icon('menu')}</button><h1>${esc(title)}</h1><div class="topbar-tools">${actions || ''}${langSwitch()}${bell()}<span class="me">${icon('user')}<span>${esc(me ? me.name : '')}</span><small>${esc(me ? t('r_' + me.role) : '')}</small></span></div></header>
      <div class="demo-strip">${icon('info')}${esc(t('demo_label'))}</div>
      <main class="dash-body" id="main">${body}</main></div></div>`;
  }

  SQ.ui = { esc, icon, money, date, dateShort, dateTime, ago, badge, media, mediaFail, qr, toast, modal, closeModal, confirmBox, paginate, pager, empty, statCard, demoTag, navbar, footer, dashLayout, langSwitch, roleHome };
})();
