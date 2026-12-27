/* =========================================================================
   Masterpiece — immersive 3D museum landing (home)
   Exterior → under the wave canopy → doors open → inside the halls.
   Scroll drives one camera path; hotspots inside focus on real galleries.
   Three.js (r128, CDN) + GSAP (already loaded). Falls back to the real
   museum photo when WebGL or Three.js is unavailable.
   Overrides SQ.landing from landing.js (SQ.showExhibit stays from there).
   ========================================================================= */
(function () {
  const e = v => SQ.ui.esc(v), ic = (n, c) => SQ.ui.icon(n, c), t = (k, v) => SQ.t(k, v);
  const ar = () => SQ.lang === 'ar', L = (en, a) => (ar() ? a : en);
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const RM = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
  const base = (() => { const l = document.querySelector('link[href*="landing/css/app.css"]'); return l ? l.href.replace(/landing\/css\/app\.css.*$/, '') : '/'; })();
  SQ.asset = p => base + String(p).replace(/^\//, '');

  const CH = [0, 1 / 8, 2 / 8, 3 / 8, 4 / 8, 5 / 8, 6 / 8, 7 / 8, 1];
  const K = i => i / 8;
  const STATIONS = [
    { slug: 'stars-space', side: -1, z: -10, col: '#2f6e9e' },
    { slug: 'machines', side: -1, z: -17, col: '#e0705c' },
    { slug: 'secret-garden', side: -1, z: -24, col: '#2c7a57' },
    { slug: 'water-energy', side: 1, z: -10, col: '#5aa9e0' },
    { slug: 'art-studio', side: 1, z: -17, col: '#f2b632' },
    { slug: 'construction', side: 1, z: -24, col: '#243247' },
  ];
  const ex = slug => SQ.exhibitions.find(g => g.slug === slug) || { slug, name: slug, name_ar: slug, cat: 'science' };
  const exName = g => (ar() ? g.name_ar : g.name);
  const catName = g => { const c = SQ.galleryCats[g.cat]; return c ? c[ar() ? 1 : 0] : ''; };
  const exImg = slug => SQ.asset('landing/images/exhibits/' + slug + '.jpg');
  const PROG_IMG = ['families.jpg', 'outreach.jpg', 'academy.jpg', 'online.png', 'birthdays.jpg', 'mobile.jpg', 'consultancy.jpg', 'children-month.png'];

  /* ------------------------------ markup ------------------------------ */
  function caps() {
    const n = SQ.exhibitions.length;
    const c = [
      `<div class="mp-cap mp-cap-hero" data-c="0">
         <p class="mp-script" aria-hidden="true">${L("Children's Museum", 'متحف الأطفال')}</p>
         <h1 data-split>${L('Step inside.', 'تفضّل بالدخول.')}</h1>
         <p class="mp-lead">${L('Book online, skip the queue.', 'احجز أونلاين، وتجاوز الطابور.')}</p>
         <div class="mp-row"><button class="btn primary lg mp-magnet" data-go="1">${L('Start the story', 'ابدأ القصة')}${ic('arrow', 'flip')}</button><a class="btn ghost lg" href="#book">${e(t('nav_book'))}</a></div>
       </div>`,
      `<div class="mp-cap" data-c="1"><span class="mp-tag">${L('The usual morning', 'الصباح المعتاد')}</span><h2>${L('No booking? Long queue.', 'بدون حجز؟ طابور طويل.')}</h2></div>`,
      `<div class="mp-cap" data-c="2"><span class="mp-tag">${ic('calendar')}CMJ Q</span><h2>${L('Book from your phone.', 'احجز من هاتفك.')}</h2></div>`,
      `<div class="mp-cap" data-c="3"><span class="mp-tag">${L('Smart lane', 'المسار الذكي')}</span><h2>${L('Skip the line.', 'تجاوز الطابور.')}</h2></div>`,
      `<div class="mp-cap" data-c="4"><span class="mp-tag">${ic('qr')}${L('At the door', 'عند الباب')}</span><h2>${L('One scan at the door.', 'مسحة واحدة عند الباب.')}</h2></div>`,
      `<div class="mp-cap" data-c="5"><span class="mp-tag">${L('Welcome', 'أهلاً وسهلاً')}</span><h2>${L('Welcome in.', 'أهلاً بكم.')}</h2></div>`,
      `<div class="mp-cap" data-c="6"><span class="mp-tag">${L('Inside', 'في الداخل')}</span><h2>${L(`${n} galleries.`, `${n} قاعة.`)}</h2></div>`,
      `<div class="mp-cap mp-cap-end" data-c="7"><div class="mp-row"><a class="btn primary sm" href="#exhibitions">${e(t('all_galleries'))}${ic('arrow', 'flip')}</a><a class="btn ghost sm" href="#book">${e(t('nav_book'))}</a></div></div>`,
    ];
    return c.join('');
  }

  function phoneUI() {
    const days = Array.from({ length: 7 }, (_, i) => { const d = new Date(); d.setDate(d.getDate() + i + 1); return d; });
    const pick = days.findIndex(d => SQ.hoursFor(d));
    const tk = (SQ.ticketTypes || []).slice(0, 3);
    const price = k => Number(k.price) === 0 ? L('Free', 'مجاني') : `${Number(k.price).toFixed(3).replace(/\.?0+$/, '')} ${L('JOD', 'د.أ')}`;
    return `
    <div class="mp-phone" id="mp-phone" aria-hidden="true"><div class="mp-ph-screen"><i class="mp-ph-island"></i>
      <div class="mp-ph-bar"><span dir="ltr">9:41</span><b>CMJ Q</b></div>
      <div class="mp-ph-s" data-s="0"><h4>${L('Pick a day', 'اختر اليوم')}</h4><div class="mp-ph-cal">${days.map((d, i) => `<span class="${i === pick ? 'pick' : ''} ${SQ.hoursFor(d) ? '' : 'off'}"><small>${e(d.toLocaleDateString(ar() ? 'ar-JO' : 'en-GB', { weekday: 'short' }))}</small>${d.getDate()}</span>`).join('')}</div><p class="mp-ph-note">${L('Closed days are greyed out', 'الأيام المغلقة باللون الرمادي')}</p></div>
      <div class="mp-ph-s" data-s="1"><h4>${L('Pick a time', 'اختر الوقت')}</h4>${[['10:00 – 12:00', .3], ['12:00 – 14:00', .7], ['14:00 – 16:00', 1]].map((r, i) => `<div class="mp-ph-slot ${i === 0 ? 'pick' : ''} ${r[1] >= 1 ? 'full' : ''}"><b dir="ltr">${r[0]}</b><i><em style="width:${r[1] * 100}%"></em></i></div>`).join('')}</div>
      <div class="mp-ph-s" data-s="2"><h4>${L('Tickets', 'التذاكر')}</h4>${(tk.length ? tk : [{ name: L('Visitor', 'زائر'), price: 0 }]).map((k, i) => `<div class="mp-ph-row"><span>${e(k.name)}<small>${e(price(k))}</small></span><b>${i === 0 ? 2 : i === 1 ? 2 : 0}</b></div>`).join('')}<div class="mp-ph-pay">${ic('check')}${L('Paid securely', 'تم الدفع بأمان')}</div></div>
      <div class="mp-ph-s" data-s="3"><h4 class="c">${L('Your ticket', 'تذكرتك')}</h4><div class="mp-ph-qr">${SQ.ui.qr('CMJQ-FAMILY-TICKET', 132)}</div><p class="mp-ph-note c">${L('4 visitors · 10:00', '4 زوار · 10:00')}</p></div>
    </div></div>
    <div class="mp-verify" id="mp-verify" aria-hidden="true"><i>${ic('check')}</i><span><b>${L('Booking verified', 'تم التحقق من الحجز')}</b></span></div>`;
  }

  function visitBlock() {
    const M = SQ.config.museum, today = SQ.hoursFor(new Date());
    const tickets = (SQ.ticketTypes || []).slice(0, 4);
    const fmt = h => `${h}:00`;
    return `
    <section class="mp-visit" id="mp-visit">
      <div class="wrap mp-visit-grid">
        <div class="mp-visit-head" data-rv>
          <p class="mp-script sm" aria-hidden="true">${L('Plan your day', 'خطط ليومك')}</p>
          <h2>${L('Everything you need before you arrive.', 'كل ما تحتاجه قبل أن تصل.')}</h2>
          <div class="mp-today ${today ? 'open' : 'closed'}"><i></i><span>${today ? L('Open today', 'مفتوح اليوم') : L('Closed today', 'مغلق اليوم')}</span>${today ? `<b dir="ltr">${fmt(today[0])} – ${fmt(today[1])}</b>` : ''}</div>
        </div>
        <div class="mp-visit-col" data-rv>
          <h3>${ic('clock')}${e(t('hours_title'))}</h3>
          ${M.hours.slice(0, 2).map(h => `<div class="mp-hours"><small>${e(t(h.k))}${h.range ? ` · <span dir="ltr">${e(h.range)}</span>` : ''}</small>${h.rows.map(r => `<p><span>${e(t(r[0]))}</span><b dir="ltr">${r[1] === 'closed' ? e(t('closed')) : e(r[1])}</b></p>`).join('')}</div>`).join('')}
          <a class="mp-link" href="#plan">${e(t('nav_plan'))}${ic('arrow', 'flip')}</a>
        </div>
        <div class="mp-visit-col" data-rv>
          <h3>${ic('ticket')}${e(t('nav_tickets'))}</h3>
          ${tickets.length ? tickets.map(k => `<p class="mp-tk"><span>${e(k.name)}</span><b>${Number(k.price) === 0 ? L('Free', 'مجاني') : `<span dir="ltr">${Number(k.price).toFixed(3).replace(/\.?0+$/, '')}</span> ${L('JOD', 'د.أ')}`}</b></p>`).join('') : `<p class="muted">${L('Ticket types will appear here.', 'ستظهر أنواع التذاكر هنا.')}</p>`}
          <a class="mp-link" href="#tickets">${e(t('details'))}${ic('arrow', 'flip')}</a>
        </div>
        <div class="mp-visit-col" data-rv>
          <h3>${ic('map')}${e(t('address'))}</h3>
          <p>${e(ar() ? M.address_ar : M.address_en)}</p>
          <p dir="ltr" class="mp-phone"><a href="${M.phoneHref}">${e(M.phone)}</a></p>
          <a class="mp-link" href="${M.maps}" target="_blank" rel="noopener">${e(t('directions'))}${ic('arrow', 'flip')}</a>
        </div>
      </div>
    </section>`;
  }

  function galleriesBlock() {
    return `
    <section class="mp-gal" aria-label="${e(t('nav_exhibitions'))}">
      <div class="wrap mp-gal-head" data-rv>
        <div><p class="mp-script sm" aria-hidden="true">${L('Galleries', 'القاعات')}</p><h2>${L('Pick a world, any world.', 'اختر عالمًا، أي عالم.')}</h2></div>
        <div class="mp-gal-nav"><button class="mp-round" data-gal="-1" aria-label="${e(t('prev'))}">${ic('chevl', 'flip')}</button><button class="mp-round" data-gal="1" aria-label="${e(t('next'))}">${ic('chevr', 'flip')}</button><a class="btn ghost" href="#exhibitions">${e(t('all_galleries'))}</a></div>
      </div>
      <div class="mp-gal-track" id="mp-gal-track">
        ${SQ.exhibitions.map((g, i) => `<button class="mp-gal-card ${i % 5 === 0 ? 'wide' : ''}" data-ex="${e(g.slug)}" data-tilt>
          <span class="mp-gal-img"><img src="${e(exImg(g.slug))}" alt="${e(exName(g))}" loading="lazy" decoding="async" onerror="this.closest('.mp-gal-card').classList.add('noimg');this.remove()"></span>
          <span class="mp-gal-txt"><small>${e(catName(g))}</small><b>${e(exName(g))}</b></span></button>`).join('')}
      </div>
    </section>`;
  }

  function programsBlock() {
    return `
    <section class="mp-progs">
      <div class="wrap">
        <div class="mp-progs-head" data-rv><p class="mp-script sm" aria-hidden="true">${L('Beyond the halls', 'أبعد من القاعات')}</p><h2>${e(t('programs'))}</h2><a class="mp-link" href="#about">${e(t('nav_about'))}${ic('arrow', 'flip')}</a></div>
        <div class="mp-progs-grid">
          ${SQ.programs.map((p, i) => `<figure class="mp-prog p${i}" data-rv="img"><img src="${e(SQ.asset('landing/images/programs/' + PROG_IMG[i]))}" alt="${e(ar() ? p[1] : p[0])}" loading="lazy" decoding="async"><figcaption>${e(ar() ? p[1] : p[0])}</figcaption></figure>`).join('')}
        </div>
      </div>
    </section>`;
  }

  function reviewsBlock() {
    const list = (SQ.reviews || []).filter(r => r && r.rating && r.comment);
    if (!list.length) return '';
    const stars = n => Array.from({ length: 5 }, (_, i) => `<i class="${i < n ? 'on' : ''}">★</i>`).join('');
    return `
    <section class="mp-revs" aria-label="${L('Visitor reviews', 'آراء الزوار')}">
      <div class="wrap">
        <div class="mp-revs-head" data-rv><p class="mp-script sm" aria-hidden="true">${L('From our visitors', 'من زوارنا')}</p><h2>${L('What families say.', 'ماذا تقول العائلات.')}</h2></div>
        <div class="mp-revs-grid">
          ${list.map(r => `<figure class="mp-rev" data-rv>
            <div class="mp-rev-stars" aria-label="${r.rating}/5">${stars(r.rating)}</div>
            ${r.comment ? `<blockquote dir="auto">${e(r.comment)}</blockquote>` : ''}
            <figcaption><span class="mp-rev-av" aria-hidden="true">${e((r.name || '?').charAt(0))}</span><b dir="auto">${e(r.name || L('Visitor', 'زائر'))}</b></figcaption>
          </figure>`).join('')}
        </div>
      </div>
    </section>`;
  }

  function render() {
    return `
    <div class="mp-home">
      <section class="mp-film" id="mp-film" aria-label="${L('Virtual visit', 'زيارة افتراضية')}">
        <div class="mp-stage" id="mp-stage">
          <canvas id="mp-canvas" aria-hidden="true"></canvas>
          <div class="mp-still" aria-hidden="true"><img src="${e(SQ.asset('landing/images/museum.png'))}" alt=""></div>
          <div class="mp-shade" aria-hidden="true"></div>
          <div class="mp-loader" id="mp-loader" aria-hidden="true"><p class="mp-script">${L("Children's Museum", 'متحف الأطفال')}</p><i><b id="mp-load"></b></i></div>
          <div class="mp-caps">${caps()}</div>
          ${phoneUI()}
          <div class="mp-hot" id="mp-hot">${STATIONS.map((s, i) => `<button class="mp-spot" data-st="${i}" aria-label="${e(exName(ex(s.slug)))}"><i>${i + 1}</i><span>${e(exName(ex(s.slug)))}</span></button>`).join('')}</div>
          <aside class="mp-panel" id="mp-panel" aria-live="polite" hidden></aside>
          <nav class="mp-rail" aria-label="${L('Chapters', 'الفصول')}">
            <i class="mp-rail-fill" id="mp-rail-fill"></i>
            ${[L('Garden', 'الحديقة'), L('The queue', 'الطابور'), L('Booking', 'الحجز'), L('Smart lane', 'المسار الذكي'), L('Scan', 'المسح'), L('Doors', 'الأبواب'), L('Inside', 'الداخل'), L('Galleries', 'القاعات')].map((n, i) => `<button data-go="${i}"><span>${e(n)}</span></button>`).join('')}
          </nav>
          <a class="mp-skip" href="#mp-visit" id="mp-skip">${L('Skip the tour', 'تخطَّ الجولة')}${ic('arrow','down')}</a>
          <div class="mp-cue" id="mp-cue" aria-hidden="true"><i></i></div>
        </div>
      </section>
      ${visitBlock()}
      ${galleriesBlock()}
      ${programsBlock()}
      ${reviewsBlock()}
      <section class="mp-final">
        <div class="wrap mp-final-in" data-rv>
          <p class="mp-script xl" aria-hidden="true">${L('See you soon', 'نراكم قريبًا')}</p>
          <h2>${e(t('s9_title'))}</h2>
          <div class="mp-row"><a class="btn sun lg mp-magnet" href="#book">${e(t('cta_book'))}${ic('arrow', 'flip')}</a><a class="btn ghost-light lg" href="#plan">${e(t('nav_plan'))}</a></div>
        </div>
      </section>
    </div>`;
  }

  /* ------------------------------ 3D scene ------------------------------ */
  let cleanup = [], debugFn = null;
  const on = (el, ev, fn, o) => { el.addEventListener(ev, fn, o); cleanup.push(() => el.removeEventListener(ev, fn, o)); };

  function webglOK() {
    try { const c = document.createElement('canvas'); return !!(window.WebGLRenderingContext && (c.getContext('webgl2') || c.getContext('webgl'))); } catch (_) { return false; }
  }

  function buildScene(canvas, stage, onProgress) {
    const T = window.THREE, mobile = Math.min(innerWidth, innerHeight) < 700;
    let seed = 11; const rnd = () => (seed = seed * 16807 % 2147483647) / 2147483647;
    const renderer = new T.WebGLRenderer({ canvas, antialias: !mobile, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(devicePixelRatio || 1, mobile ? 1.5 : 1.75));
    renderer.toneMapping = T.ACESFilmicToneMapping; renderer.toneMappingExposure = 1.0;
    renderer.shadowMap.enabled = true; renderer.shadowMap.type = T.PCFSoftShadowMap;

    const scene = new T.Scene();
    const camera = new T.PerspectiveCamera(45, 1, 0.1, 400);
    const disposables = [];
    const keep = x => { disposables.push(x); return x; };
    const std = (color, o) => keep(new T.MeshStandardMaterial(Object.assign({ color, roughness: .85, metalness: 0 }, o || {})));
    const mesh = (geo, mat, x, y, z, o) => { const m = new T.Mesh(keep(geo), mat); m.position.set(x, y, z); if (!o || o.cast !== false) m.castShadow = true; m.receiveShadow = true; scene.add(m); return m; };
    const ctex = (w, h, draw, rep) => { const c = document.createElement('canvas'); c.width = w; c.height = h; draw(c.getContext('2d'), w, h); const tx = keep(new T.CanvasTexture(c)); tx.anisotropy = 4; if (rep) { tx.wrapS = tx.wrapT = T.RepeatWrapping; tx.repeat.set(rep[0], rep[1]); } return tx; };

    /* sky + fog */
    scene.background = ctex(4, 512, (x, w, h) => { const g = x.createLinearGradient(0, 0, 0, h); g.addColorStop(0, '#1f5fb8'); g.addColorStop(.4, '#3f82d4'); g.addColorStop(.7, '#8dbbe8'); g.addColorStop(.9, '#cfe2f2'); g.addColorStop(1, '#e9eef0'); x.fillStyle = g; x.fillRect(0, 0, w, h); });
    scene.fog = new T.Fog('#cfdfec', 70, 190);

    /* light */
    scene.add(new T.HemisphereLight('#d7ecff', '#b89f78', .55));
    const sun = new T.DirectionalLight('#fff0d4', 1.3); sun.position.set(42, 58, 34); sun.castShadow = true;
    const S = sun.shadow; S.mapSize.set(mobile ? 1024 : 2048, mobile ? 1024 : 2048); S.camera.left = -55; S.camera.right = 55; S.camera.top = 55; S.camera.bottom = -55; S.camera.far = 180; S.bias = -.0004; S.normalBias = .02;
    scene.add(sun);
    [-10, -17, -24].forEach(z => { const p = new T.PointLight('#fff1dc', .45, 24); p.position.set(0, 7.4, z); scene.add(p); });

    /* ground, garden, path */
    const ground = mesh(new T.PlaneGeometry(260, 260), std('#8f6c4e', { roughness: 1 }), 0, 0, 0, { cast: false }); ground.rotation.x = -Math.PI / 2;
    const path = mesh(new T.PlaneGeometry(6.5, 46), std('#e3d9c7'), 0, .02, 25, { cast: false }); path.rotation.x = -Math.PI / 2;
    const plaza = mesh(new T.PlaneGeometry(58, 21), std('#d9cdb8'), 2.5, .025, 10.5, { cast: false }); plaza.rotation.x = -Math.PI / 2;
    const curve = mesh(new T.PlaneGeometry(5, 60), std('#efe6d6'), 18, .021, 34, { cast: false }); curve.rotation.x = -Math.PI / 2; curve.rotation.z = .5;
    mesh(new T.BoxGeometry(14, 1.6, .6), std('#c9cdcc'), 23, .8, 11);
    mesh(new T.BoxGeometry(.6, 1.6, 12), std('#c9cdcc'), 29.7, .8, 5);
    for (let i = 0; i < 4; i++) mesh(new T.BoxGeometry(8 - i * .4, .22, 1.1), std('#e2dccf'), 22 + i * .2, .11 + i * .22, 10.2 - i * 1.1);

    const shrubGeo = keep(new T.IcosahedronGeometry(1, 1));
    const shrubMat = std('#ffffff', { flatShading: true, roughness: 1 });
    const N = mobile ? 360 : 760, shrubs = new T.InstancedMesh(shrubGeo, shrubMat, N);
    const SH = ['#9aa58e', '#8c9a80', '#a7b09a', '#7f8f73', '#b3b8a2', '#93a087'].map(c => new T.Color(c));
    const dm = new T.Object3D(); let placed = 0;
    const spots = []; for (let gz = 13; gz < 46; gz += 2.3) for (let gx = -46; gx < 46; gx += 2.3) { if (rnd() < .3) continue; spots.push([gx + (rnd() - .5) * .5, gz + (rnd() - .5) * .5]); }
    let si = 0;
    while (placed < N && si < spots.length) {
      const [x, z] = spots[si++];
      if (Math.abs(x) < 4.2 || (z < 22 && x > -26 && x < 30) || (x > 12 && Math.abs((x - 18) * Math.cos(.5) - (z - 34) * Math.sin(.5)) < 3.5 && z > 8)) continue;
      const s = .62 + rnd() * .22; dm.position.set(x, s * .45, z); dm.scale.set(s * 1.25, s * .6, s * 1.2); dm.rotation.y = rnd() * 6; dm.updateMatrix();
      shrubs.setMatrixAt(placed, dm.matrix); shrubs.setColorAt(placed, SH[Math.floor(rnd() * SH.length)]); placed++;
    }
    shrubs.count = placed; if (shrubs.instanceColor) shrubs.instanceColor.needsUpdate = true; shrubs.castShadow = true; shrubs.receiveShadow = true; scene.add(shrubs);

    /* palms + bollards */
    const trunkM = std('#8a6a4a'), frondM = std('#7f9c5a', { flatShading: true });
    [[-28, 14], [7.5, 24], [-9, 27], [8.5, 33], [-29, 25], [34, 18]].forEach(([x, z]) => {
      const h = 3 + rnd() * 1.6; mesh(new T.CylinderGeometry(.12, .2, h, 6), trunkM, x, h / 2, z);
      for (let k = 0; k < 6; k++) { const f = mesh(new T.SphereGeometry(1, 6, 4), frondM, x, h, z); f.scale.set(1.5, .12, .38); f.rotation.y = k * Math.PI / 3; f.rotation.z = -.35; f.position.x += Math.cos(k * Math.PI / 3) * .9; f.position.z -= Math.sin(k * Math.PI / 3) * .9; }
    });
    const curbM = std('#d8d2c6');
    [-3.5, 3.5].forEach(x => mesh(new T.BoxGeometry(.3, .25, 34), curbM, x, .12, 29));
    const bolM = std('#d9dcdb'), bolTop = std('#fff3cf', { emissive: '#ffd98a', emissiveIntensity: .6 });
    for (let z = 6; z < 44; z += 5) [-3.8, 3.8].forEach(x => { mesh(new T.CylinderGeometry(.12, .12, .9, 8), bolM, x, .45, z); mesh(new T.CylinderGeometry(.13, .13, .08, 8), bolTop, x, .92, z); });

    /* museum shell (hollow, with a door) */
    const concrete = std('#cfd3d2'), white = std('#eeebe4');
    mesh(new T.BoxGeometry(.6, 9, 30), concrete, -14.3, 4.5, -15);
    mesh(new T.BoxGeometry(.6, 9, 30), concrete, 14.3, 4.5, -15);
    mesh(new T.BoxGeometry(29.2, 9, .6), concrete, 0, 4.5, -30.3);
    mesh(new T.BoxGeometry(29.8, .6, 31), std('#bfc4c4', { roughness: .9 }), 0, 9.3, -15);
    for (let i = 0; i < 4; i++) { const sp = mesh(new T.BoxGeometry(6, .12, 3.2), std('#2c3e55', { metalness: .6, roughness: .3 }), -6 + i * 7, 10.1, -8); sp.rotation.x = -.35; }
    mesh(new T.BoxGeometry(11.6, 9, .6), concrete, -8.2, 4.5, 0);
    mesh(new T.BoxGeometry(11.6, 9, .6), concrete, 8.2, 4.5, 0);
    mesh(new T.BoxGeometry(4.8, 4.6, .6), concrete, 0, 6.7, 0);
    const glass = std('#4f7799', { metalness: .55, roughness: .12, envMapIntensity: 1 });
    mesh(new T.PlaneGeometry(10.5, 5.4), glass, 8.4, 3.1, .31, { cast: false });
    mesh(new T.PlaneGeometry(3.2, 4.2), glass, -4.2, 2.3, .31, { cast: false });
    for (let x = 3.6; x <= 13.6; x += 1.4) mesh(new T.BoxGeometry(.08, 5.4, .12), std('#2b3a4a'), x, 3.1, .36, { cast: false });
    [1.4, 2.8, 4.2].forEach(y => mesh(new T.BoxGeometry(10.5, .07, .12), std('#2b3a4a'), 8.4, y + .4, .36, { cast: false }));
    mesh(new T.PlaneGeometry(1.5, 1.1), std('#b8433a', { roughness: .8 }), 4.6, 2.2, .4, { cast: false });
    mesh(new T.BoxGeometry(5.2, .25, .5), white, 0, 4.5, .45);
    const doorM = std('#9cc7e6', { transparent: true, opacity: .42, metalness: .3, roughness: .05 });
    const doorL = mesh(new T.BoxGeometry(2.3, 4.3, .08), doorM, -1.15, 2.15, .4, { cast: false });
    const doorR = mesh(new T.BoxGeometry(2.3, 4.3, .08), doorM, 1.15, 2.15, .4, { cast: false });
    [doorL, doorR].forEach(d => { const f = new T.Mesh(keep(new T.BoxGeometry(2.32, .12, .1)), white); f.position.y = 1.2; d.add(f); });
    const gateGlow = mesh(new T.PlaneGeometry(4.6, 4.3), std('#fff3d6', { emissive: '#ffe2a3', emissiveIntensity: 0, transparent: true, opacity: 0 }), 0, 2.15, -.25, { cast: false });

    /* sandstone block with sign */
    const stoneTex = ctex(512, 512, (x, w, h) => { x.fillStyle = '#d8c39d'; x.fillRect(0, 0, w, h); for (let i = 0; i < 2600; i++) { x.fillStyle = `rgba(${120 + rnd() * 80},${90 + rnd() * 60},${50 + rnd() * 40},.08)`; x.fillRect(rnd() * w, rnd() * h, 2 + rnd() * 6, 2 + rnd() * 6); } x.strokeStyle = 'rgba(110,85,50,.4)'; x.lineWidth = 3; [[.1, 0, .35, 1], [.35, 0, .95, .8], [0, .62, 1, .52]].forEach(([a, b, c2, d]) => { x.beginPath(); x.moveTo(a * w, b * h); x.lineTo(c2 * w, d * h); x.stroke(); }); });
    const block = mesh(new T.BoxGeometry(9, 12, 2.3), std('#ffffff', { map: stoneTex, roughness: .95 }), -10.5, 6, .85);
    const signTex = ctex(1024, 512, (x, w, h) => { x.clearRect(0, 0, w, h); x.fillStyle = '#3d3c3a'; x.textAlign = 'center'; x.direction = 'rtl'; x.font = '700 190px "Aref Ruqaa", "IBM Plex Sans Arabic", serif'; x.fillText('متحف الأطفال', w / 2, 240); x.direction = 'ltr'; x.font = '96px "Great Vibes", cursive'; x.fillText("The Children's Museum", w / 2, 380); x.fillStyle = '#ffb5a7'; x.beginPath(); x.arc(w / 2 - 300, 420, 18, 0, 7); x.fill(); x.fillStyle = '#ffda76'; x.beginPath(); x.arc(w / 2, 440, 18, 0, 7); x.fill(); x.fillStyle = '#b9ddf5'; x.beginPath(); x.arc(w / 2 + 300, 420, 18, 0, 7); x.fill(); });
    mesh(new T.PlaneGeometry(6.6, 3.3), std('#ffffff', { map: signTex, transparent: true, roughness: .9 }), -10.5, 4.2, 2.02, { cast: false });

    /* cantilever slab + dome */
    { const band = mesh(new T.CylinderGeometry(11.4, 11.4, 1.5, 48, 1, true, Math.PI * .02, Math.PI * .78), std('#ece7dd', { side: T.DoubleSide, roughness: .7 }), -24, 9.6, -6); band.rotation.y = 0;
      const cap = mesh(new T.RingGeometry(9.2, 11.4, 48, 1, Math.PI * .02, Math.PI * .78), std('#e6e0d4', { side: T.DoubleSide }), -24, 10.35, -6); cap.rotation.x = -Math.PI / 2;
      mesh(new T.BoxGeometry(6, 1.5, 3.4), std('#ece7dd'), -14.6, 9.6, -2.2); }
    const domeGeo = keep(new T.SphereGeometry(9.5, 22, 8, 0, Math.PI * 2, 0, Math.PI / 2));
    const dome = mesh(domeGeo, std('#c3c8cb', { flatShading: true, roughness: .55, metalness: .15 }), -24, 0, -6);
    const domeEdges = new T.LineSegments(keep(new T.EdgesGeometry(domeGeo, 1)), keep(new T.LineBasicMaterial({ color: '#8d969c' }))); domeEdges.position.copy(dome.position); scene.add(domeEdges);
    mesh(new T.CylinderGeometry(9.7, 9.7, .5, 36), concrete, -24, .25, -6);

    /* the wave canopy + masts */
    const cg = keep(new T.PlaneGeometry(29, 9.5, 72, 8)); cg.rotateX(-Math.PI / 2);
    const cp = cg.attributes.position;
    for (let i = 0; i < cp.count; i++) { const x = cp.getX(i), z = cp.getZ(i), u = (x + 14.5) / 29; cp.setY(i, 7.9 + 1.1 * Math.sin(u * Math.PI * 2 * 1.15 + .35) + .2 * z + .25 * Math.sin(z * .5)); }
    cg.computeVertexNormals();
    const canTop = mesh(cg, std('#8b5d3b', { side: T.FrontSide, roughness: .7 }), 9, 0, 4.4);
    const canBot = new T.Mesh(cg, std('#f3ead9', { side: T.BackSide, emissive: '#8a7558', emissiveIntensity: .55, roughness: .8 })); canBot.position.set(9, -.12, 4.4); canBot.receiveShadow = false; scene.add(canBot);
    const mastM = std('#f4f1ea', { roughness: .5 }), cableM = keep(new T.LineBasicMaterial({ color: '#7d8489' }));
    [[-3.5, .1], [2.5, -.14], [8.5, .12], [14.5, -.1], [20.5, .13]].forEach(([x, tilt], i) => {
      const h = 13 + (i % 2) * 2.5, m = mesh(new T.CylinderGeometry(.13, .22, h, 8), mastM, x, h / 2, 9.9);
      m.rotation.z = tilt; m.rotation.x = -.1; m.position.x -= Math.sin(tilt) * h / 2;
      const top = new T.Vector3(x - Math.sin(tilt) * h, h * .99, 9.9 - Math.sin(.1) * h);
      [[-3, 2], [3, 2], [0, 6]].forEach(([dx, dz]) => { const g = keep(new T.BufferGeometry().setFromPoints([top, new T.Vector3(x + dx, 8, 9.2 - dz)])); scene.add(new T.Line(g, cableM)); });
    });

    /* ------------ interior ------------ */
    const floorTex = ctex(512, 512, (x, w, h) => { x.fillStyle = '#e8d3b0'; x.fillRect(0, 0, w, h); for (let y = 0; y < h; y += 32) { x.fillStyle = `rgba(150,110,60,${.05 + rnd() * .06})`; x.fillRect(0, y, w, 31); x.fillStyle = 'rgba(120,85,45,.25)'; x.fillRect(0, y + 31, w, 1); const off = rnd() * w; x.fillRect(off, y, 1, 32); } }, [4, 4]);
    const floor = mesh(new T.PlaneGeometry(27.2, 29.2), std('#ffffff', { map: floorTex, roughness: .6 }), 0, .03, -15, { cast: false }); floor.rotation.x = -Math.PI / 2;
    const wallM = std('#f6eadb', { roughness: .95 });
    const wl = mesh(new T.PlaneGeometry(29.2, 8.6), wallM, -13.95, 4.3, -15, { cast: false }); wl.rotation.y = Math.PI / 2;
    const wr = mesh(new T.PlaneGeometry(29.2, 8.6), wallM, 13.95, 4.3, -15, { cast: false }); wr.rotation.y = -Math.PI / 2;
    const backTex = ctex(1400, 440, (x, w, h) => { x.fillStyle = '#fff6ea'; x.fillRect(0, 0, w, h); ['#7cc3ee', '#ffcf4a', '#7fd0a8', '#ff9a85'].forEach((c, i) => { x.fillStyle = c; x.beginPath(); x.arc(160 + i * 360, h + 40, 230, Math.PI, 0); x.fill(); }); x.fillStyle = '#243247'; x.textAlign = 'center'; x.font = '150px "Great Vibes", cursive'; x.fillText(ar() ? '' : 'Learn through play', w / 2, 170); if (ar()) { x.direction = 'rtl'; x.font = '700 120px "Aref Ruqaa", serif'; x.fillText('نتعلّم باللعب', w / 2, 170); } });
    mesh(new T.PlaneGeometry(27.2, 8.6), std('#ffffff', { map: backTex, roughness: .95 }), 0, 4.3, -29.95, { cast: false });
    const ceil = mesh(new T.PlaneGeometry(27.2, 29.2), std('#f4eee4'), 0, 8.95, -15, { cast: false }); ceil.rotation.x = Math.PI / 2;
    const skyM = std('#ffffff', { emissive: '#fff8e8', emissiveIntensity: .5 });
    [-6, 0, 6].forEach(x => mesh(new T.BoxGeometry(1.2, .1, 26), skyM, x, 8.88, -15, { cast: false }));
    const fwi = mesh(new T.PlaneGeometry(27.2, 8.6), std('#f2ebe0'), 0, 4.3, -.35, { cast: false }); fwi.rotation.y = Math.PI; fwi.visible = false;

    // hanging mobiles (hidden: the halls show real exhibits now)
    const mobiles = new T.Group(); mobiles.visible = false; scene.add(mobiles);
    const lineM = keep(new T.LineBasicMaterial({ color: '#b9aa95' }));
    [['#ffda76', 'sphere'], ['#ffb5a7', 'torus'], ['#b9ddf5', 'sphere'], ['#bce5d0', 'tetra'], ['#ffda76', 'torus'], ['#ffb5a7', 'sphere'], ['#b9ddf5', 'tetra']].forEach(([c, k], i) => {
      const g = k === 'sphere' ? new T.SphereGeometry(.55, 20, 14) : k === 'torus' ? new T.TorusGeometry(.6, .18, 12, 28) : new T.TetrahedronGeometry(.75);
      const y = 6.2 + (i % 3) * .5, x = (i % 2 ? 1 : -1) * (1 + (i * 1.7) % 4), z = -8.5 - i * 3.2;
      const m = new T.Mesh(keep(g), std(c, { roughness: .4 })); m.position.set(x, y, z); m.castShadow = true; mobiles.add(m);
      const ln = new T.Line(keep(new T.BufferGeometry().setFromPoints([new T.Vector3(x, y, z), new T.Vector3(x, 8.9, z)])), lineM); mobiles.add(ln);
    });

    // stations
    const loader = new T.TextureLoader(); let loaded = 0;
    const spin = [];
    const stations = STATIONS.map(s => {
      const sx = s.side * 7.5, g = new T.Group(); g.position.set(sx, 0, s.z); scene.add(g);
      const ped = new T.Mesh(keep(new T.CylinderGeometry(2.3, 2.5, .35, 40)), std(s.col, { roughness: .6 })); ped.position.y = .18; ped.receiveShadow = true; ped.castShadow = true; g.add(ped);
      const ring = new T.Mesh(keep(new T.TorusGeometry(2.45, .05, 8, 60)), std('#243247')); ring.rotation.x = Math.PI / 2; ring.position.y = .37; g.add(ring);
      // framed photo on the wall
      const frame = new T.Mesh(keep(new T.BoxGeometry(.15, 4.5, 6.5)), std('#243247')); frame.position.set(s.side * 6.35, 4.1, 0); g.add(frame);
      const photoM = std('#e7dfd2', { roughness: .8 });
      const photo = new T.Mesh(keep(new T.PlaneGeometry(6.2, 4.2)), photoM); photo.position.set(s.side * 6.26, 4.1, 0); photo.rotation.y = -s.side * Math.PI / 2; g.add(photo);
      loader.load(exImg(s.slug), tx => { tx.anisotropy = 4; keep(tx); const iw = tx.image.width, ih = tx.image.height, a = iw / ih, b = 4.1 / 2.8; if (a > b) { tx.repeat.set(b / a, 1); tx.offset.set((1 - b / a) / 2, 0); } else { tx.repeat.set(1, a / b); tx.offset.set(0, (1 - a / b) / 2); } photoM.map = tx; photoM.color.set('#ffffff'); photoM.needsUpdate = true; onProgress(++loaded / STATIONS.length); }, undefined, () => onProgress(++loaded / STATIONS.length));
      // real exhibit panel on the pedestal
      const booth = new T.Group(); booth.position.set(0, .35, 0); booth.rotation.y = -s.side * (Math.PI / 2 - .75); g.add(booth);
      const bFrame = new T.Mesh(keep(new T.BoxGeometry(4.9, 3.4, .16)), std('#fffaf2', { roughness: .6 })); bFrame.position.y = 2.25; bFrame.castShadow = true; booth.add(bFrame);
      const bPhoto = new T.Mesh(keep(new T.PlaneGeometry(4.6, 3.1)), photoM); bPhoto.position.set(0, 2.25, .09); booth.add(bPhoto);
      [-1.9, 1.9].forEach(x => { const leg = new T.Mesh(keep(new T.BoxGeometry(.12, .6, .12)), std('#243247')); leg.position.set(x, .3, 0); booth.add(leg); });
      const plateTex = ctex(512, 96, (x, w, h) => { x.fillStyle = s.col; x.fillRect(0, 0, w, h); x.fillStyle = '#ffffff'; x.textAlign = 'center'; x.textBaseline = 'middle'; x.direction = ar() ? 'rtl' : 'ltr'; x.font = `700 46px ${ar() ? '"IBM Plex Sans Arabic"' : '"Plus Jakarta Sans"'}, sans-serif`; x.fillText(exName(ex(s.slug)), w / 2, h / 2 + 2); });
      const plate = new T.Mesh(keep(new T.PlaneGeometry(3, .56)), std('#ffffff', { map: plateTex, roughness: .7 })); plate.position.set(0, .3, .1); booth.add(plate);
      // icon object (kept for the old animation hooks, not shown)
      const obj = new T.Group(); obj.position.y = 1.9; obj.visible = false; g.add(obj);
      const add = (geo, c, x, y, z, o) => { const m = new T.Mesh(keep(geo), std(c, o)); m.position.set(x, y, z); m.castShadow = true; obj.add(m); return m; };
      if (s.slug === 'stars-space') { add(new T.SphereGeometry(1, 32, 20), '#ffc93c', 0, 0, 0, { roughness: .5 }); const r = add(new T.TorusGeometry(1.6, .07, 10, 64), '#ff7b63', 0, 0, 0); r.rotation.x = 1.25; add(new T.SphereGeometry(.22, 16, 10), '#b9ddf5', 1.9, .5, 0); spin.push([obj, .25]); }
      if (s.slug === 'machines') { [[0, 0, 1.1, '#ff7b63'], [1.35, .9, .7, '#ffc93c']].forEach(([x, y, r, c], k) => { const gear = new T.Group(); gear.position.set(x - .5, y, 0); obj.add(gear); const d = new T.Mesh(keep(new T.CylinderGeometry(r, r, .35, 28)), std(c, { roughness: .45, metalness: .2 })); d.rotation.x = Math.PI / 2; d.castShadow = true; gear.add(d); for (let k2 = 0; k2 < 12; k2++) { const tth = new T.Mesh(keep(new T.BoxGeometry(.28, .32, .35)), std(c)); const a = k2 / 12 * Math.PI * 2; tth.position.set(Math.cos(a) * (r + .1), Math.sin(a) * (r + .1), 0); tth.rotation.z = a; gear.add(tth); } spin.push([gear, k ? -.9 : .6, 'z']); }); }
      if (s.slug === 'secret-garden') { add(new T.CylinderGeometry(.16, .28, 1.8, 8), '#8a6a4a', 0, -.6, 0); [[0, .8, 0, 1], [.6, .5, .3, .7], [-.6, .45, -.2, .75]].forEach(([x, y, z, r]) => add(new T.IcosahedronGeometry(r, 1), '#4fb07a', x, y, z, { flatShading: true })); add(new T.SphereGeometry(.16, 10, 8), '#ffb5a7', .5, 1.2, .5); }
      if (s.slug === 'water-energy') { const wheel = new T.Group(); obj.add(wheel); const tor = new T.Mesh(keep(new T.TorusGeometry(1.15, .09, 10, 48)), std('#2f6e9e')); wheel.add(tor); for (let k = 0; k < 8; k++) { const sp = new T.Mesh(keep(new T.BoxGeometry(.08, 2.3, .08)), std('#2f6e9e')); sp.rotation.z = k * Math.PI / 8; wheel.add(sp); const b = new T.Mesh(keep(new T.BoxGeometry(.5, .32, .5)), std('#b9ddf5')); const a = k / 8 * Math.PI * 2; b.position.set(Math.cos(a) * 1.15, Math.sin(a) * 1.15, 0); wheel.add(b); } wheel.rotation.y = Math.PI / 2; spin.push([wheel, .5, 'x']); add(new T.SphereGeometry(.25, 16, 12), '#b9ddf5', 0, 1.6, 0, { roughness: .1, metalness: .2 }); }
      if (s.slug === 'art-studio') { add(new T.BoxGeometry(.1, 2.4, .1), '#8a6a4a', -.5, -.3, .5); add(new T.BoxGeometry(.1, 2.4, .1), '#8a6a4a', .5, -.3, .5); add(new T.BoxGeometry(1.5, 1.2, .08), '#fffdf8', 0, .3, .45); ['#ffb5a7', '#ffda76', '#b9ddf5', '#bce5d0'].forEach((c, k) => add(new T.SphereGeometry(.12, 10, 8), c, -.4 + k * .27, .35, .52)); const pal = add(new T.CylinderGeometry(.55, .55, .06, 24), '#e2c79a', 0, -1.3, -.4); pal.rotation.x = .3; }
      if (s.slug === 'construction') { [[0, -1, 0, '#ffb5a7'], [.8, -1, .2, '#b9ddf5'], [.4, -.2, .1, '#ffda76'], [-.7, -1, -.3, '#bce5d0'], [-.3, -.2, -.2, '#b9ddf5'], [.1, .6, 0, '#ffb5a7']].forEach(([x, y, z, c]) => add(new T.BoxGeometry(.75, .75, .75), c, x, y + .1, z, { roughness: .5 })); }
      const anchor = new T.Vector3(sx, 4.6, s.z);
      const cam = new T.Vector3(-s.side * 1.2, 3.1, s.z + 5.2), tgt = new T.Vector3(s.side * 9.5, 2.6, s.z);
      return { g, obj, anchor, cam, tgt };
    });

    /* ------------ people ------------ */
    const PS = 1.25, gcache = {}, mcache = {};
    const G = (k, f) => gcache[k] || (gcache[k] = keep(f()));
    const M = (c, o) => { const k = c + (o ? JSON.stringify(o) : ''); return mcache[k] || (mcache[k] = std(c, Object.assign({ roughness: .82 }, o || {}))); };
    function person(o) {
      const g = new T.Group(), body = new T.Group(); g.add(body); body.scale.setScalar((o.child ? .62 : 1) * (o.h || 1) * PS);
      const LL = .82;
      const legs = [-1, 1].map(sd => { const pv = new T.Group(); pv.position.set(sd * .095, LL, 0); const lg = new T.Mesh(G('leg', () => new T.CylinderGeometry(.068, .055, LL - .04, 10)), M(o.pants)); lg.position.y = -(LL - .04) / 2; lg.castShadow = true; pv.add(lg); const sh = new T.Mesh(G('shoe', () => new T.BoxGeometry(.1, .07, .25)), M(o.shoes || '#2b2b2b')); sh.position.set(0, -LL + .035, .045); sh.castShadow = true; pv.add(sh); body.add(pv); return pv; });
      const hip = new T.Mesh(G('hip', () => new T.CylinderGeometry(.145, .155, .14, 14)), M(o.pants)); hip.scale.z = .7; hip.position.y = LL + .03; body.add(hip);
      const tor = new T.Mesh(G(o.dress ? 'dress' : 'torso', () => o.dress ? new T.CylinderGeometry(.16, .26, .95, 16) : new T.CylinderGeometry(.17, .145, .62, 14)), M(o.shirt)); tor.scale.z = .7; tor.position.y = o.dress ? LL - .1 : LL + .31; tor.castShadow = true; body.add(tor);
      const arms = [-1, 1].map(sd => { const pv = new T.Group(); pv.position.set(sd * .215, LL + .56, 0); const am = new T.Mesh(G('arm', () => new T.CylinderGeometry(.05, .041, .6, 8)), M(o.sleeve || o.shirt)); am.position.y = -.3; am.castShadow = true; pv.add(am); const hd = new T.Mesh(G('hand', () => new T.SphereGeometry(.048, 10, 8)), M(o.skin)); hd.position.y = -.62; pv.add(hd); body.add(pv); return pv; });
      const nk = new T.Mesh(G('neck', () => new T.CylinderGeometry(.045, .052, .09, 8)), M(o.skin)); nk.position.y = LL + .65; body.add(nk);
      const head = new T.Group(); head.position.y = LL + .8; body.add(head);
      const face = new T.Mesh(G('head', () => new T.SphereGeometry(.115, 20, 16)), M(o.skin)); face.scale.set(.9, 1.08, .98); face.castShadow = true; head.add(face);
      [-1, 1].forEach(sd => { const ey = new T.Mesh(G('eye', () => new T.SphereGeometry(.013, 8, 6)), M('#1d1a18')); ey.position.set(sd * .04, .015, .102); head.add(ey); });
      if (o.hijab) {
        const hj = new T.Mesh(G('hijab', () => new T.SphereGeometry(.132, 20, 16, Math.PI * .78, Math.PI * 1.44)), M(o.hijab, { side: T.DoubleSide })); hj.scale.set(.98, 1.1, 1.02); head.add(hj);
        const dr = new T.Mesh(G('drape', () => new T.CylinderGeometry(.12, .25, .24, 16)), M(o.hijab)); dr.position.y = -.17; dr.scale.z = .75; head.add(dr);
      } else {
        const hr = new T.Mesh(G('hair', () => new T.SphereGeometry(.124, 18, 10, 0, Math.PI * 2, 0, Math.PI * .55)), M(o.hair || '#2a211c')); hr.scale.set(.93, 1.05, 1.02); hr.position.set(0, .012, -.008); hr.rotation.x = -.18; head.add(hr);
        if (o.long) { const lh = new T.Mesh(G('long', () => new T.BoxGeometry(.2, .26, .07)), M(o.hair || '#2a211c')); lh.position.set(0, -.12, -.09); head.add(lh); }
      }
      g.userData = { body, legs, arms, head, w: Math.random() * 6 };
      return g;
    }
    function walk(pp, amt, dt) {
      const u = pp.userData; u.w += dt * 9 * amt;
      const a = amt;
      u.legs[0].rotation.x = Math.sin(u.w) * .5 * a; u.legs[1].rotation.x = -Math.sin(u.w) * .5 * a;
      if (!u.holdL) u.arms[0].rotation.x = -Math.sin(u.w) * .42 * a; if (!u.holdR) u.arms[1].rotation.x = Math.sin(u.w) * .42 * a;
      u.body.position.y = Math.abs(Math.sin(u.w)) * .035 * a;
    }
    const SKIN = ['#f1d3b8', '#e0b48f', '#c99671', '#a87652', '#e8c4a2'];
    const SHIRT = ['#7d4a52', '#3f5f7a', '#d8cbb3', '#5f6f52', '#a65f45', '#2f3a4c', '#c7a65b', '#8a8f99', '#f3efe6', '#6b4f7a'];
    const PANTS = ['#2f3a4c', '#3a3f47', '#4b5b70', '#6a5a48', '#24292f'];
    const HIJAB = ['#c7b29a', '#5b3e4f', '#2f4b5a', '#d9cfc2', '#7a5a46'];
    const pickC = a => a[Math.floor(rnd() * a.length)];
    const randomPerson = child => { const f = rnd() < .5; return person({ child, skin: pickC(SKIN), shirt: pickC(SHIRT), pants: pickC(PANTS), hair: pickC(['#1f1712', '#3a2a20', '#5a3d2b']), hijab: f && !child && rnd() < .65 ? pickC(HIJAB) : null, dress: f && !child && rnd() < .4, long: f, h: .92 + rnd() * .14 }); };

    // ticket kiosk + the long queue (the problem)
    const kioskM = std('#e3e0d8'), kioskTop = std('#8b5d3b');
    mesh(new T.BoxGeometry(3.4, 2.9, 1.8), kioskM, -21.5, 1.45, 9);
    mesh(new T.BoxGeometry(3.9, .22, 2.3), kioskTop, -21.5, 3, 9);
    mesh(new T.PlaneGeometry(2.4, 1.1), std('#3b5a73', { metalness: .5, roughness: .2 }), -21.5, 1.75, 9.91, { cast: false });
    const kioskSign = ctex(512, 160, (x, w, h) => { x.fillStyle = '#243247'; x.fillRect(0, 0, w, h); x.fillStyle = '#ffda76'; x.textAlign = 'center'; x.font = '700 64px "Plus Jakarta Sans", sans-serif'; x.fillText('TICKETS', w / 2, 74); x.direction = 'rtl'; x.font = '700 50px "IBM Plex Sans Arabic", sans-serif'; x.fillText('التذاكر', w / 2, 138); });
    mesh(new T.PlaneGeometry(2.4, .75), std('#ffffff', { map: kioskSign, emissive: '#ffffff', emissiveMap: kioskSign, emissiveIntensity: .25 }), -21.5, 2.55, 9.92, { cast: false });
    const postM = std('#c9ced3', { metalness: .6, roughness: .3 }), ropeM = keep(new T.LineBasicMaterial({ color: '#b9503c' }));
    const queueSpots = [], rows = [[12.2, -18.6, -5.2], [14.6, -6.2, -19.6], [17, -19.6, -6.2]];
    rows.forEach(([z, x0, x1], ri) => {
      const posts = [];
      for (let k = 0; k <= 6; k++) { const x = x0 + (x1 - x0) * k / 6; [z - .9, z + .9].forEach(zz => { mesh(new T.CylinderGeometry(.05, .07, 1.05, 8), postM, x, .52, zz); posts.push(new T.Vector3(x, .98, zz)); }); }
      for (let k = 0; k < 6; k++) [0, 1].forEach(side => { const a = posts[k * 2 + side], b = posts[(k + 1) * 2 + side]; scene.add(new T.Line(keep(new T.BufferGeometry().setFromPoints([a, b])), ropeM)); });
      const n = mobile ? 4 : 8;
      for (let k = 0; k < n; k++) queueSpots.push([x0 + (x1 - x0) * (k + .5) / n + (rnd() - .5) * .3, z + (rnd() - .5) * .35, ri % 2 ? Math.PI / 2 : -Math.PI / 2]);
    });
    queueSpots.unshift([-20.8, 11, Math.PI]);
    const crowd = queueSpots.map(([x, z, ry], i) => { const pp = randomPerson(i % 4 === 3); pp.position.set(x, 0, z); pp.rotation.y = ry + (rnd() - .5) * .5; pp.userData.sway = rnd() * 6; scene.add(pp); return pp; });
    crowd.forEach((pp, i) => { if (i % 5 === 2) pp.userData.arms[0].rotation.x = -.5; if (i % 7 === 3) pp.userData.head.rotation.y = .6; });

    // smart lane: painted mint strip + sign
    const lane = mesh(new T.PlaneGeometry(1.3, 29), std('#9fd4b8', { roughness: .9 }), 1.7, .03, 17.5, { cast: false }); lane.rotation.x = -Math.PI / 2;
    for (let z = 5; z < 31; z += 3) { const ar2 = mesh(new T.CircleGeometry(.32, 3), std('#ffffff', { roughness: .9 }), 1.7, .035, z, { cast: false }); ar2.rotation.x = -Math.PI / 2; ar2.rotation.z = Math.PI / 2; }
    const laneSign = ctex(512, 256, (x, w, h) => { x.fillStyle = '#2c7a57'; x.fillRect(0, 0, w, h); x.fillStyle = '#fff'; x.textAlign = 'center'; x.font = '700 58px "Plus Jakarta Sans", sans-serif'; x.fillText('CMJ Q', w / 2, 84); x.font = '600 40px "Plus Jakarta Sans", sans-serif'; x.fillText('Smart entry', w / 2, 142); x.direction = 'rtl'; x.font = '700 44px "IBM Plex Sans Arabic", sans-serif'; x.fillText('الدخول الذكي', w / 2, 210); });
    mesh(new T.CylinderGeometry(.06, .06, 2.6, 8), postM, 3.6, 1.3, 7.2);
    mesh(new T.PlaneGeometry(1.5, .75), std('#ffffff', { map: laneSign, emissive: '#ffffff', emissiveMap: laneSign, emissiveIntensity: .2, side: T.DoubleSide }), 3.6, 2.35, 7.25, { cast: false });

    // staff member at the door with a scanner
    const staff = person({ skin: '#d6a77f', shirt: '#243247', pants: '#2b2f36', hair: '#1f1712' });
    staff.position.set(3.1, 0, 1.6); staff.rotation.y = -.75; scene.add(staff);
    const lany = new T.Mesh(G('lany', () => new T.BoxGeometry(.11, .15, .02)), M('#bce5d0', { emissive: '#bce5d0', emissiveIntensity: .2 })); lany.position.set(0, .82 + .32, .11); staff.userData.body.add(lany);
    const scanner = new T.Mesh(G('scanner', () => new T.BoxGeometry(.09, .05, .2)), M('#1d232b')); scanner.position.set(0, -.62, .08); staff.userData.arms[1].add(scanner);
    const scanLed = new T.Mesh(G('led', () => new T.BoxGeometry(.06, .012, .05)), std('#ff5a4a', { emissive: '#ff5a4a', emissiveIntensity: 1 })); scanLed.position.set(0, .03, .05); scanner.add(scanLed);
    staff.userData.holdR = true;

    // the family (mother holds the phone)
    const famDefs = [
      { skin: '#e0b48f', shirt: '#c7a65b', pants: '#3a3f47', hijab: '#2f4b5a', dress: true, off: [0, 0] },
      { skin: '#c99671', shirt: '#3f5f7a', pants: '#2f3a4c', hair: '#1f1712', off: [.75, .55] },
      { skin: '#e0b48f', shirt: '#ff9a85', pants: '#4b5b70', hair: '#3a2a20', long: true, child: true, off: [-.6, .25] },
      { skin: '#c99671', shirt: '#7cc3ee', pants: '#2f3a4c', hair: '#1f1712', child: true, off: [.25, -.65] },
    ];
    const family = famDefs.map(d => { const pp = person(d); pp.userData.off = d.off; scene.add(pp); return pp; });
    const mom = family[0]; mom.userData.holdR = true;
    const qrTex = ctex(128, 256, (x, w, h) => { x.fillStyle = '#fffdf8'; x.fillRect(0, 0, w, h); x.fillStyle = '#243247'; x.fillRect(0, 0, w, 34); let rows2 = null; try { rows2 = window.SQQR && window.SQQR('CMJQ-FAMILY-TICKET'); } catch (_) {} if (rows2) { const n = rows2.length, sz = 104 / n; rows2.forEach((r, yy) => r.forEach((on, xx) => { if (on) x.fillRect(12 + xx * sz, 70 + yy * sz, sz + .3, sz + .3); })); } x.fillStyle = '#2c7a57'; x.fillRect(16, 196, 96, 24); });
    const phone = new T.Mesh(G('phone', () => new T.BoxGeometry(.085, .17, .012)), M('#1b1f26', { roughness: .3, metalness: .4 }));
    const phoneScreen = new T.Mesh(G('phscr', () => new T.PlaneGeometry(.075, .155)), std('#ffffff', { map: qrTex, emissive: '#ffffff', emissiveMap: qrTex, emissiveIntensity: .55 })); phoneScreen.position.z = .0065; phone.add(phoneScreen);
    phone.position.set(0, -.6, .07); phone.rotation.x = -.35; mom.userData.arms[1].add(phone);
    const beamM = keep(new T.LineBasicMaterial({ color: '#3ddc84', transparent: true, opacity: 0 }));
    const beamG = keep(new T.BufferGeometry().setFromPoints([new T.Vector3(), new T.Vector3()])), beam = new T.Line(beamG, beamM); scene.add(beam);

    /* camera path: eased stop at every chapter, no overshoot */
    const camPath = pts => ({ getPoint(p, out) { const n = pts.length - 1, f = clamp(p, 0, 1) * n, i = Math.min(n - 1, Math.floor(f)), k = f - i, e2 = k * k * (3 - 2 * k); return out.copy(pts[i]).lerp(pts[i + 1], e2); } });
    const V = (x, y, z) => new T.Vector3(x, y, z);
    const posC = camPath([V(44, 27, 62), V(-1, 3.6, 25), V(5.8, 3.3, 37.5), V(7.5, 3.2, 17), V(4.1, 1.95, 5.2), V(0, 2.5, 4.6), V(0, 2.6, -2.8), V(0, 7.2, -1.3), V(0, 8.1, -1.5)]);
    const tgtC = camPath([V(-5, 2.5, 6), V(-13, 1.6, 13), V(1.2, 1.4, 30.4), V(1.3, 1.5, 10), V(1.7, 1.55, 2.2), V(0, 2.3, -6), V(0, 2.6, -15), V(0, .9, -17), V(0, .5, -19)]);

    return { T, renderer, scene, camera, posC, tgtC, doorL, doorR, gateGlow, stations, spin, mobiles, disposables, crowd, staff, family, mom, phone, phoneScreen, scanner, scanLed, beam, beamG, beamM, walk,
      resize() { const w = stage.clientWidth, h = stage.clientHeight; renderer.setSize(w, h, false); camera.aspect = w / h; this.baseFov = camera.aspect < .8 ? 64 : camera.aspect < 1.2 ? 54 : 45; camera.fov = this.baseFov; camera.updateProjectionMatrix(); },
      dispose() { disposables.forEach(d => { try { d.dispose(); } catch (_) {} }); renderer.dispose(); try { renderer.forceContextLoss(); } catch (_) {} },
    };
  }

  /* ------------------------------ mount ------------------------------ */
  function mount() {
    SQ.landing.unmount();
    const film = document.getElementById('mp-film'), stage = document.getElementById('mp-stage'), canvas = document.getElementById('mp-canvas');
    if (!film) return;
    const nav = document.getElementById('nav');
    const capsEl = [...stage.querySelectorAll('.mp-cap')], rail = [...stage.querySelectorAll('.mp-rail button')], fill = document.getElementById('mp-rail-fill');
    const hot = document.getElementById('mp-hot'), spots = [...hot.querySelectorAll('.mp-spot')], panel = document.getElementById('mp-panel'), cue = document.getElementById('mp-cue');
    const loaderEl = document.getElementById('mp-loader'), loadBar = document.getElementById('mp-load'), phoneEl = document.getElementById('mp-phone'), verifyEl = document.getElementById('mp-verify');
    let verifyOn = false;
    let three = null, v3 = null, camP = null, camT = null, raf = 0, pS = 0, pT = 0, intro = RM() ? 1 : 0, focus = { k: 0, i: -1, at: 0 }, mx = 0, my = 0, time0 = performance.now();
    const doneLoading = () => { loaderEl.classList.add('done'); };

    let alive = true; cleanup.push(() => { alive = false; });
    const fontsReady = () => { try { return Promise.race([Promise.all(['96px "Great Vibes"', '700 100px "Aref Ruqaa"'].map(f => document.fonts.load(f))), new Promise(r => setTimeout(r, 1800))]); } catch (_) { return Promise.resolve(); } };
    const init3d = () => {
    if (window.THREE && webglOK()) {
      try {
        three = buildScene(canvas, stage, k => { loadBar.style.width = Math.round(k * 100) + '%'; if (k >= 1) doneLoading(); });
        three.resize(); film.classList.add('is-3d');
        setTimeout(doneLoading, 3500);
        if (!RM()) { if (window.gsap) gsap.to({ v: 0 }, { v: 1, duration: 2.8, ease: 'power3.out', delay: .3, onUpdate() { intro = this.targets()[0].v; } }); else intro = 1; }
      } catch (err) { console.warn('3D unavailable', err); three = null; }
    }
    if (!three) { film.classList.add('no-3d'); doneLoading(); intro = 1; }
    v3 = three ? new three.T.Vector3() : null; camP = three ? new three.T.Vector3() : null; camT = three ? new three.T.Vector3() : null;
    };
    fontsReady().then(() => { if (alive) init3d(); });

    const scrollToP = p => { const top = film.offsetTop + p * (film.offsetHeight - innerHeight); scrollTo({ top, behavior: RM() ? 'auto' : 'smooth' }); };
    stage.addEventListener('click', ev => {
      const go = ev.target.closest('[data-go]'); if (go) { ev.preventDefault(); scrollToP(CH[+go.dataset.go]); return; }
      const sp = ev.target.closest('.mp-spot'); if (sp) { setFocus(+sp.dataset.st); return; }
      const cl = ev.target.closest('[data-close-panel]'); if (cl) { setFocus(-1); return; }
      const dx = ev.target.closest('[data-open-ex]'); if (dx) SQ.showExhibit(dx.dataset.openEx);
    });
    document.getElementById('mp-skip').addEventListener('click', ev => { ev.preventDefault(); const v = document.getElementById('mp-visit'); v && v.scrollIntoView({ behavior: RM() ? 'auto' : 'smooth' }); });

    function setFocus(i) {
      if (i === focus.i) i = -1;
      focus.i = i; focus.at = pT;
      spots.forEach((s, k) => s.classList.toggle('on', k === i));
      const to = i < 0 ? 0 : 1;
      if (window.gsap && !RM()) gsap.to(focus, { k: to, duration: 1.3, ease: 'power3.inOut' }); else focus.k = to;
      if (i < 0) { panel.hidden = true; panel.innerHTML = ''; return; }
      const g = ex(STATIONS[i].slug);
      panel.innerHTML = `<button class="mp-panel-x" data-close-panel aria-label="${e(t('close'))}">${ic('x')}</button>
        <span class="mp-panel-img"><img src="${e(exImg(g.slug))}" alt="${e(exName(g))}"></span>
        <small>${e(catName(g))}</small><h3>${e(exName(g))}</h3><p class="muted">${e(ar() ? g.name : g.name_ar)}</p>
        <div class="mp-row"><button class="btn primary sm" data-open-ex="${e(g.slug)}">${e(t('details'))}</button><a class="btn ghost sm" href="#exhibitions">${e(t('all_galleries'))}</a></div>`;
      panel.hidden = false;
    }
    on(document, 'keydown', ev => { if (ev.key === 'Escape' && focus.i >= 0) setFocus(-1); });
    on(stage, 'pointermove', ev => { const r = stage.getBoundingClientRect(); mx = (ev.clientX - r.left) / r.width - .5; my = (ev.clientY - r.top) / r.height - .5; });
    on(window, 'resize', () => three && three.resize());

    
    let forceP = null;
    function tick(now) { raf = requestAnimationFrame(tick); step(now); }
    function step(now) {
      const r = film.getBoundingClientRect(), span = Math.max(1, r.height - innerHeight);
      pT = forceP != null ? forceP : clamp(-r.top / span, 0, 1);
      pS += (pT - pS) * (RM() || forceP != null ? 1 : .08);
      if (Math.abs(pT - pS) < .0002) pS = pT;
      const p = pS;
      if (nav) nav.classList.toggle('scrolled', scrollY > 10);
      if (forceP == null && focus.i >= 0 && Math.abs(pT - focus.at) > .012) setFocus(-1);

      capsEl.forEach((c, i) => { const last = capsEl.length - 1; let d = p - CH[i] - (i === last ? .04 : 0); if (i === 0 && d < 0) d = 0; if (i === last && d > 0) d = 0; const o = clamp(1 - Math.abs(d) / .085, 0, 1) * (focus.i >= 0 ? 0 : 1); c.style.opacity = o; c.style.transform = `translate3d(0,${(1 - o) * (d > 0 ? -24 : 24)}px,0)`; c.classList.toggle('live', o > .5); });
      let near = 0; CH.slice(0, rail.length).forEach((c, i) => { if (p >= c - .04) near = i; });
      rail.forEach((b, i) => { b.classList.toggle('on', i === near); b.classList.toggle('done', i < near); });
      fill.style.setProperty('--k', p);
      cue.style.opacity = clamp(1 - p * 14, 0, 1);
      const phOn = clamp(1 - Math.abs(p - K(2) - .01) / .07, 0, 1); phoneEl.style.opacity = phOn; phoneEl.classList.toggle('live', phOn > .3); phoneEl.dataset.s = String(Math.max(0, Math.min(3, Math.floor((p - K(2) + .06) / .03))));
      film.classList.toggle('inside', p > K(5) + .05); film.classList.toggle('at-start', p < .08);
      if (!three || (forceP == null && (r.bottom < 0 || r.top > innerHeight))) return;

      const time = (now - time0) / 1000, dt = Math.min(.05, (now - (step.last || now)) / 1000); step.last = now;
      const open = clamp((p - K(4) - .02) / .06, 0, 1), oe = open * open * (3 - 2 * open);
      /* the family: waits with the phone, walks the smart lane, is scanned, walks in */
      const fz = p < K(2) + .01 ? 31 : p < K(4) ? 31 - (31 - 3.4) * ((p - K(2) - .01) / (K(4) - K(2) - .01)) : p < K(4) + .07 ? 3.4 : Math.max(-7, 3.4 - (p - K(4) - .07) / (K(6) - K(4) - .07) * 10.4);
      const fx = p < K(4) + .07 ? 1.65 : 1.65 * clamp(1 - (p - K(4) - .07) / .05, 0, 1);
      const moving = Math.abs(p - (step.lastP == null ? p : step.lastP)) > .00002 && ((p > K(2) + .01 && p < K(4)) || p > K(4) + .07);
      step.lastP = p;
      three.family.forEach(pp => { const o = pp.userData.off; pp.position.set(fx + o[0], 0, fz + o[1]); pp.rotation.y = Math.PI; three.walk(pp, moving ? 1 : 0, dt); if (!moving) { pp.userData.legs.forEach(l => l.rotation.x *= .85); } });
      const phoneUp = (p > K(1) + .06 && p < K(3) - .03) || (p > K(4) - .05 && p < K(4) + .07);
      three.mom.userData.arms[1].rotation.x += ((phoneUp ? -1.05 : -.15) - three.mom.userData.arms[1].rotation.x) * .15;
      const scanning = p > K(4) - .035 && p < K(4) + .06, ok = p > K(4) + .005;
      three.staff.userData.arms[1].rotation.x += ((scanning ? -1.2 : -.25) - three.staff.userData.arms[1].rotation.x) * .15;
      three.scanLed.material.color.set(ok ? '#3ddc84' : '#ff5a4a'); three.scanLed.material.emissive.set(ok ? '#3ddc84' : '#ff5a4a');
      three.beamM.opacity = scanning ? (ok ? .9 : .5 + .4 * Math.sin(time * 20)) : 0; three.beamM.color.set(ok ? '#3ddc84' : '#ff5a4a');
      if (scanning) { three.scene.updateMatrixWorld(); const a = new three.T.Vector3(), b = new three.T.Vector3(); three.scanner.getWorldPosition(a); three.phone.getWorldPosition(b); three.beamG.setFromPoints([a, b]); }
      if (!RM()) three.crowd.forEach((pp, i) => { const u = pp.userData; u.body.rotation.z = Math.sin(time * .9 + u.sway) * .025; u.head.rotation.y = Math.sin(time * .4 + u.sway) * .35; if (i % 6 === 1) u.body.position.y = Math.abs(Math.sin(time * 3 + i)) * .06; });
      verifyOn = ok && p < K(5) + .02;
      three.doorL.position.x = -1.15 - oe * 2.3; three.doorR.position.x = 1.15 + oe * 2.3;
      three.gateGlow.material.opacity = oe * .5; three.gateGlow.material.emissiveIntensity = oe;
      if (!RM()) { three.spin.forEach(([o, s, ax]) => { o.rotation[ax || 'y'] += s * .016; }); three.mobiles.rotation.y = Math.sin(time * .15) * .02; three.stations.forEach((s, i) => { s.obj.position.y = 1.9 + Math.sin(time * 1.2 + i) * .08; }); }

      three.posC.getPoint(p, camP); three.tgtC.getPoint(p, camT);
      if (intro < 1) { const k = 1 - intro; camP.x += k * 26; camP.y += k * 18; camP.z += k * 30; }
      const par = (1 - focus.k) * (RM() ? 0 : 1);
      camT.x += mx * 1.6 * par; camT.y -= my * .9 * par;
      if (focus.k > 0 && focus.i >= 0) { const s = three.stations[focus.i]; camP.lerp(s.cam, focus.k); camT.lerp(s.tgt, focus.k); }
      const fov = three.baseFov + clamp((p - .55) / .2, 0, 1) * (three.camera.aspect < .8 ? 20 : 10) * (1 - focus.k); if (Math.abs(three.camera.fov - fov) > .01) { three.camera.fov = fov; three.camera.updateProjectionMatrix(); }
      three.camera.position.copy(camP); three.camera.lookAt(camT);
      three.renderer.render(three.scene, three.camera);

      const showHot = p > K(7) - .03;
      hot.classList.toggle('on', showHot);
      const W = stage.clientWidth, H = stage.clientHeight;
      verifyEl.classList.toggle('live', !!verifyOn);
      if (verifyOn) { three.staff.userData.head.getWorldPosition(v3); v3.y += .9; v3.project(three.camera); verifyEl.style.transform = `translate3d(${(v3.x + 1) / 2 * W}px,${(1 - v3.y) / 2 * H}px,0)`; }
      if (showHot) {
        const sr = stage.getBoundingClientRect(), blocks = [...capsEl.filter(c => c.classList.contains('live')), panel.hidden ? null : panel].filter(Boolean).map(b => b.getBoundingClientRect());
        three.stations.forEach((s, i) => {
          v3.copy(s.anchor).project(three.camera);
          const x = (v3.x + 1) / 2 * W, y = (1 - v3.y) / 2 * H, vis = v3.z < 1 && Math.abs(v3.x) < 1.05 && Math.abs(v3.y) < 1.05;
          spots[i].style.transform = `translate3d(${x}px,${y}px,0)`; spots[i].classList.toggle('vis', vis);
          const ax = sr.left + x, ay = sr.top + y, hit = blocks.some(b => ax > b.left - 140 && ax < b.right + 30 && ay > b.top - 30 && ay < b.bottom + 30);
          spots[i].classList.toggle('quiet', hit);
        });
      }
    }
    raf = requestAnimationFrame(tick);
    // QA hook: SQ.landing.debug(0.5) renders the journey at that point; SQ.landing.debug(null) returns to scroll.
    debugFn = (p, slot) => { forceP = p; intro = 1; doneLoading(); if (slot != null) setFocus(slot); if (focus.i >= 0) focus.k = 1; step(performance.now()); return { p, three: !!three, cam: three ? three.camera.position.toArray().map(v => +v.toFixed(2)) : null, tgt: camT ? camT.toArray().map(v => +v.toFixed(2)) : null, hit: (() => { if (!three) return null; const rc = new three.T.Raycaster(); rc.setFromCamera({ x: 0, y: 0 }, three.camera); const h = rc.intersectObjects(three.scene.children, true)[0]; return h ? [h.object.geometry.type, h.object.position.toArray().map(v => +v.toFixed(1)), +h.distance.toFixed(1)] : null; })() }; };
    cleanup.push(() => { debugFn = null; });

    // galleries strip
    const track = document.getElementById('mp-gal-track');
    document.querySelectorAll('[data-gal]').forEach(b => b.onclick = () => { const dir = +b.dataset.gal * (ar() ? -1 : 1); track.scrollBy({ left: dir * track.clientWidth * .7, behavior: RM() ? 'auto' : 'smooth' }); });
    track.addEventListener('click', ev => { const c = ev.target.closest('[data-ex]'); if (c) SQ.showExhibit(c.dataset.ex); });
    track.addEventListener('keydown', ev => { if (ev.key === 'ArrowRight' || ev.key === 'ArrowLeft') { ev.preventDefault(); track.scrollBy({ left: (ev.key === 'ArrowRight' ? 1 : -1) * 320, behavior: 'smooth' }); } });

    cleanup.push(() => { cancelAnimationFrame(raf); if (three) three.dispose(); });
  }

  SQ.landing = {
    render, mount,
    unmount() { cleanup.forEach(fn => { try { fn(); } catch (_) {} }); cleanup = []; },
    refreshTry() {}, debug: (p, slot) => (debugFn ? debugFn(p, slot) : null),
  };
})();
