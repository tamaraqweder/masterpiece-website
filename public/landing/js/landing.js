/* =========================================================================
   Smart Queue — landing film (v4): minimal walking families
   One pinned stage, one master timeline (p: 0 → 1), scrubbed by scroll
   (GSAP ScrollTrigger; CSS-sticky fallback). Scroll forward = walk forward,
   scroll back = walk back, stop = everyone stops.
   Characters follow the client's reference: round head + hair cap,
   tapered body, soft rounded limbs — in the site palette.
   Isolated for Laravel: landing.blade.php + landing.js + landing.css
   ========================================================================= */
(function () {
  const U = () => SQ.ui, t = (k, v) => SQ.t(k, v), e = v => SQ.ui.esc(v), ic = (n, c) => SQ.ui.icon(n, c);
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const seg = (p, a, b) => clamp((p - a) / (b - a), 0, 1);
  const lerp = (a, b, k) => a + (b - a) * k;
  const io = k => k < .5 ? 4 * k * k * k : 1 - Math.pow(-2 * k + 2, 3) / 2;
  const sio = k => k * k * (3 - 2 * k);                       // smoothstep
  const out = k => 1 - Math.pow(1 - k, 3);
  const RM = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
  const CHAPTERS = [0, .15, .3, .5, .7, .86];
  let cleanup = [], lastP = 0, W = 1, H = 1;

  /* ---------------- characters (reference style) ---------------- */
  const PAL = {
    coral: ['#ffb5a7', '#e8968a', '#f2a698'], sky: ['#b9ddf5', '#8fbfe0', '#a5cfec'], sun: ['#ffda76', '#e6bd55', '#f3cb62'], mint: ['#bce5d0', '#8ec8aa', '#a6d8bd'],
    cream: ['#f1e4cf', '#cdb998', '#e2d2b6'], ink: ['#5b6b82', '#45546a', '#52627a'],
  };
  const SKIN = ['#f3dfc6', '#e6c49f', '#d4a983'], HAIR = ['#3b2f2a', '#243247', '#5a3d2b'];
  function fig(o) {
    const A = o.kind !== 'child', c = PAL[o.col || 'cream'], skin = SKIN[o.skin || 0], hair = HAIR[o.hair || 0];
    const g = A ? { vb: 110, hy: 15, hr: 8.5, st: 25, bot: 72, hip: 66, leg: 38, w1: 7.5, w2: 9.5, arm: 30, as: 30 } : { vb: 84, hy: 13, hr: 8, st: 22, bot: 53, hip: 48, leg: 30, w1: 6, w2: 7.6, arm: 21, as: 26 };
    const sw = A ? 5.6 : 4.8, foot = g.hip + g.leg;
    const leg = (cls, col) => `<line class="limb ${cls}" style="transform-origin:20px ${g.hip}px" x1="20" y1="${g.hip}" x2="20" y2="${foot}" stroke="${col}" stroke-width="${sw}" stroke-linecap="round"/>`;
    const arm = (cls, col) => `<g class="limb ${cls}" style="transform-origin:20px ${g.as}px"><line x1="20" y1="${g.as}" x2="20" y2="${g.as + g.arm}" stroke="${col}" stroke-width="${sw}" stroke-linecap="round"/>
      <rect class="prop" x="16.5" y="${g.as + g.arm - 2}" width="7" height="11" rx="1.6" fill="#243247"/><rect class="prop glow" x="17.6" y="${g.as + g.arm - .7}" width="4.8" height="7.6" rx="1" fill="#b9ddf5"/></g>`;
    const bodyPath = `M${20 - g.w1} ${g.st + 5}Q${20 - g.w1} ${g.st} 20 ${g.st}Q${20 + g.w1} ${g.st} ${20 + g.w1} ${g.st + 5}L${20 + g.w2} ${g.bot}Q20 ${g.bot + 2} ${20 - g.w2} ${g.bot}Z`;
    const hairPath = o.style === 'scarf'
      ? `<path d="M${20 - g.hr - 1.6} ${g.hy + 1}a${g.hr + 1.6} ${g.hr + 1.6} 0 0 1 ${2 * g.hr + 3.2} 0v${g.hr * .9}q-${g.hr + 1.6} ${g.hr * .7} -${2 * g.hr + 3.2} 0z" fill="${hair}"/>`
      : o.style === 'long' ? `<path d="M${20 - g.hr - .6} ${g.hy + g.hr * 1.2}V${g.hy}a${g.hr + .6} ${g.hr + .6} 0 0 1 ${2 * g.hr + 1.2} 0v-.5q-${g.hr} -1 -${g.hr * 1.4} ${g.hr * .4}q-1 ${g.hr * .6} -1 ${g.hr * 1.3}z" fill="${hair}"/>`
      : `<path d="M${20 - g.hr - .4} ${g.hy + .5}a${g.hr + .4} ${g.hr + .4} 0 0 1 ${2 * g.hr + .8} 0q-${g.hr + .4} -2.6 -${2 * g.hr + .8} 0z" fill="${hair}"/>`;
    return `<svg class="fig ${A ? 'adult' : 'child'}" viewBox="0 0 40 ${g.vb}" aria-hidden="true">
      <ellipse class="shadow" cx="20" cy="${foot + 2}" rx="${A ? 11 : 8}" ry="${A ? 2.4 : 2}" fill="rgba(36,50,71,.14)"/>
      <g class="body">${arm('arm-b', c[1])}${leg('leg-b', c[1])}${leg('leg-a', c[2] || c[1])}
        <path d="${bodyPath}" fill="${c[0]}"/>
        <circle cx="20" cy="${g.hy}" r="${g.hr}" fill="${skin}"/>${hairPath}
        ${arm('arm-a', c[1])}</g></svg>`;
  }
  const group = (members, cls, id) => `<div class="grp ${cls || ''}" ${id ? `id="${id}"` : ''}>${members.map(m => `<span class="m ${m.kind === 'child' ? 'ch' : ''}">${fig(m)}</span>`).join('')}</div>`;
  const FAM = [{ col: 'coral', hair: 1 }, { kind: 'child', col: 'sun', hair: 2, skin: 1 }, { kind: 'child', col: 'sky', style: 'long' }, { col: 'mint', style: 'scarf', hair: 0, skin: 1 }];
  const QUEUE = [
    [{ col: 'sky', skin: 2 }, { kind: 'child', col: 'coral' }, { col: 'cream', style: 'scarf', hair: 2 }],
    [{ col: 'ink', skin: 1, hair: 1 }, { kind: 'child', col: 'mint', style: 'long' }],
    [{ col: 'sun', style: 'long', skin: 0 }, { kind: 'child', col: 'sky', skin: 2 }, { kind: 'child', col: 'coral', style: 'long' }],
    [{ col: 'mint', hair: 2, skin: 2 }, { col: 'coral', style: 'scarf' }],
  ];

  /* ---------------- scene markup ---------------- */
  const lamps = () => [8, 48, 88, 128, 168].map(x => `<div class="lamp" data-x="${x}"><i></i><b></b></div>`).join('');
  const skyline = (n, seed, cls) => Array.from({ length: n }, (_, i) => { const w = 7 + ((i * 37 + seed) % 9), h = 22 + ((i * 53 + seed * 3) % 30); return `<i class="${cls}" style="--x:${i * 11 + (seed % 5)};--w:${w};--h:${h}"></i>`; }).join('');
  function museum() {
    return `<div class="museum" data-x="186"><div class="mu-body">
      <div class="mu-sign"><span>${e(t('sign_museum'))}</span><small lang="${SQ.lang === 'ar' ? 'en' : 'ar'}">${e(SQ.lang === 'ar' ? "Children's Museum" : 'متحف الأطفال')}</small></div>
      <div class="mu-wins">${['sun', 'coral', 'mint', 'sky', 'sun', 'coral'].map(c => `<i class="w-${c}"></i>`).join('')}</div>
      <div class="gate" id="gate"><div class="gate-light"></div><i class="gd gd-l"></i><i class="gd gd-r"></i></div>
      <div class="lane-sign"><span>${ic('qr')}${e(t('smart_lane'))}</span></div>
    </div></div>`;
  }
  function interior() {
    const kids = [{ kind: 'child', col: 'coral' }, { kind: 'child', col: 'sun', style: 'long', skin: 1 }, { kind: 'child', col: 'mint', skin: 2 }, { kind: 'child', col: 'sky', style: 'long' }];
    return `<div class="inside" id="inside">
      <div class="ex ex-planet"><i></i></div><div class="ex ex-rocket"><i></i><b></b></div><div class="ex ex-blocks"><i></i><i></i><i></i></div><div class="ex ex-arch"></div>
      ${kids.map((k, i) => `<div class="kid-run" data-i="${i}">${group([k], 'walking-ok')}</div>`).join('')}
      <div class="in-fam" id="in-fam">${group(FAM, 'walking-ok')}</div></div>`;
  }
  function phone() {
    const ar = SQ.lang === 'ar', money = U().money;
    const days = Array.from({ length: 14 }, (_, i) => SQ.util.addDays(new Date(), i));
    return `<div class="phone" id="phone" aria-hidden="true"><div class="ph-screen"><i class="island"></i>
      <div class="ph-status"><span dir="ltr">9:41</span><span class="ph-sig"><i></i><i></i><i></i></span></div>
      <div class="ph-app"><b>${e(t('brand'))}</b><small>${e(t('brand_sub'))}</small></div>
      <div class="scr" data-s="0"><h4>${e(t('pick_date'))}</h4><div class="ph-cal">${days.map((d, i) => `<span class="${i === 2 ? 'pick' : ''} ${SQ.hoursFor(d) ? '' : 'off'}"><small>${e(d.toLocaleDateString(ar ? 'ar-JO' : 'en-GB', { weekday: 'narrow' }))}</small>${d.getDate()}</span>`).join('')}</div></div>
      <div class="scr" data-s="1"><h4>${e(t('pick_slot'))}</h4>${[['10:00 – 12:00', 6], ['12:00 – 14:00', 14], ['14:00 – 16:00', 0]].map((r, i) => `<div class="ph-row ${i === 1 ? 'pick' : ''} ${r[1] ? '' : 'full'}"><span dir="ltr">${r[0]}</span><span class="cap"><i style="width:${(20 - r[1]) / 20 * 100}%"></i></span><small>${r[1] ? e(t('places_left', { n: r[1], c: 20 })) : e(t('full'))}</small></div>`).join('')}</div>
      <div class="scr" data-s="2"><h4>${e(t('pick_tickets'))}</h4>
        <div class="ph-row two"><span>${e(ar ? 'مقيم' : 'Resident')}<small>${money(3.5)}</small></span><span class="step"><i>−</i><b id="ph-q1">1</b><i>+</i></span></div>
        <div class="ph-row two"><span>${e(ar ? 'طفل دون سنة' : 'Under one')}<small>${e(t('t_free'))}</small></span><span class="step"><i>−</i><b id="ph-q2">0</b><i>+</i></span></div>
        <div class="ph-sum"><span id="ph-vc"></span><b id="ph-total"></b></div></div>
      <div class="scr" data-s="3"><h4>${e(t('checkout'))}</h4><div class="stripe"><small>${e(t('stripe_test'))}</small><div class="cardf" dir="ltr">•••• •••• •••• 4242</div><div class="ph-total"><span>${e(t('total_price'))}</span><b>${money(10.5)}</b></div>
        <div class="paybtn" id="paybtn"><span class="pay-a">${e(t('confirm_pay', { amount: money(10.5) }))}</span><span class="pay-b"><i class="spin"></i>${e(t('paying'))}</span><span class="pay-c">${ic('check')}${e(t('paid'))}</span></div></div></div>
      <div class="scr" data-s="4"><div class="ph-ok">${ic('check')}</div><h4 class="center">${e(t('booked_title'))}</h4><p class="center ph-mute">${e(t('booked_text'))}</p></div>
      <div class="scr" data-s="5"><div class="ph-ticket"><small>${e(t('booking_number'))}</small><b dir="ltr">CMJ-1213-4821</b><div class="ph-qr">${U().qr('SQ-DEMO-CMJ-1213-4821', 150)}</div><small class="ph-mute">${e(t('group_of'))} · 12:00 – 14:00</small></div></div>
    </div></div>`;
  }
  const flip = () => `<span class="st-flip" data-st="confirmed">${U().badge('confirmed')}${U().badge('waiting')}${U().badge('inside')}</span>`;

  function render() {
    const ar = SQ.lang === 'ar', M = SQ.config.museum, ch = t('f_chapters');
    const cap = (id, h, sub, extra) => `<div class="cap" id="cap-${id}"><h2>${e(h)}</h2>${sub ? `<p>${sub}</p>` : ''}${extra || ''}</div>`;
    const echo = (en, a) => `<p class="echo" lang="${ar ? 'en' : 'ar'}" dir="${ar ? 'ltr' : 'rtl'}">${e(ar ? en : a)}</p>`;
    return `
    <section class="film" id="film-section" aria-label="${e(t('f_a'))}"><div class="stage" id="stage">
      <div class="frame" id="frame">
        <div class="sky"><i class="sun-disc"></i></div>
        <div class="far" id="far">${skyline(26, 7, 'bf')}</div>
        <div class="zoom" id="zoom"><div class="world" id="world">
          <div class="mid">${skyline(18, 3, 'bm')}</div>${lamps()}${museum()}
          <div class="road"><i class="curb"></i><i class="walkway"></i></div>
          ${[[118, -1], [92, -1]].map(([x], i) => `<div class="ent passer" data-k="passer${i}">${group(i ? [{ col: 'sky', skin: 1 }, { kind: 'child', col: 'sun' }] : [{ col: 'cream', style: 'long', skin: 2 }], 'face-l')}</div>`).join('')}
          ${QUEUE.map((q, i) => `<div class="ent queue" data-k="q${i}">${group(q, 'waiting')}</div>`).join('')}
          <div class="ent staff" data-k="staff">${group([{ col: 'ink', style: 'scarf', hair: 1, skin: 1 }], 'face-l scan-ready')}<span class="tagline-sm">${e(t('staff_w'))}</span></div>
          <div class="ent hero" data-k="hero" id="hero">${group(FAM, '', 'fam')}<span class="you">${e(t('you_lbl'))}</span></div>
        </div></div>
        ${interior()}
        <div class="veil" id="veil"></div><div class="bloom" id="bloom"></div>
      </div>
      <div class="caps">
        <div class="cap" id="cap-a"><p class="eyebrow">${e(ar ? M.name_ar : M.name_en)}</p><h1>${e(t('f_a'))}</h1>${echo('Every adventure begins with a visit.', 'كل مغامرة تبدأ بزيارة')}</div>
        ${cap('b', t('f_b'), `<span class="note">${e(t('s3_note'))}</span>`)}
        ${cap('c', t('f_c'), e(t('st_flow')))}
        ${cap('d', t('f_d'), e(t('show_at_entrance')))}
        ${cap('e', t('f_e'), '')}
        <div class="cap" id="cap-f"><h2>${e(t('f_f'))}</h2>${echo('Less waiting. More exploring.', 'انتظار أقل، واكتشاف أكثر')}<div class="row"><a class="btn primary lg" href="#book">${e(t('cta_book'))}${ic('arrow', 'flip')}</a><button class="btn ghost lg" data-film="replay">${ic('refresh')}${e(t('replay'))}</button></div></div>
      </div>
      <div class="clock" id="clock" aria-hidden="true"><span class="dial"><i class="hh"></i><i class="mm"></i></span><span><small>${e(t('wait_lbl'))}</small><b><span id="clock-n">0</span> ${e(t('s3_min'))}</b></span></div>
      <div class="bubble scan-card" id="scan-card" aria-hidden="true"><div class="sc-row"><span class="sc-qr">${ic('qr')}</span><b dir="ltr">CMJ-1213-4821</b><span class="sc-n">${ic('users')} 4</span></div>
        <div class="sc-checks"><span class="c1">${ic('check')}${e(t('pay_ok'))}</span><span class="c2">${ic('check')}${e(t('today'))} · 12:00</span></div><div class="sc-st"><small>${e(t('status_lbl'))}</small>${flip()}</div></div>
      <div class="bubble push" id="push" aria-hidden="true"><span class="brand-mark sm"><i></i><i></i><i></i></span><div><small>${e(t('s6_notify'))}</small><b>${e(t('msg_ready'))}</b></div></div>
      ${phone()}
      <div class="pp-mini" id="pp-mini" aria-hidden="true"><div class="ppm-head"><span class="kid-av">${ar ? 'س' : 'S'}</span><div><b>${e(ar ? 'سلمى' : 'Salma')}</b><small>${e(t('passport'))}</small></div><b class="ppm-pts" id="ppm-pts">90</b></div>
        <p class="ppm-q">${e(t('pp_q'))}</p><div class="ppm-a"><span>${e(t('pp_opts')[1])}</span><b class="ppm-plus">+20</b></div><div class="ppm-bar"><i id="ppm-bar"></i></div>
        <div class="ppm-reward">${ic('gift')}<span>${e(t('s8_unlocked'))} · ${e(ar ? 'المستكشف الصغير' : 'Junior Explorer')}</span></div></div>
      <button class="film-sound" id="film-sound" aria-pressed="false">${ic('mute')}<span>${e(t('sound_play'))}</span></button>
      <a class="film-skip" href="#book">${e(t('skip_book'))}${ic('arrow', 'flip')}</a>
      <div class="film-ui"><nav class="film-progress" aria-label="${e(ch.join(' · '))}"><div class="fp-track"><i id="fp-fill"></i></div>
        <ol>${ch.map((c, i) => `<li><button data-chapter="${i}" style="--at:${CHAPTERS[i]}">${e(c)}</button></li>`).join('')}</ol></nav>
        <div class="rm-steps"><button class="btn ghost sm" data-step="-1">${ic('chevl', 'flip')}${e(t('prev'))}</button><button class="btn ghost sm" data-step="1">${e(t('next'))}${ic('chevr', 'flip')}</button></div></div>
      <span class="film-tag">${e(t('concept'))} · ${e(t('demo'))}</span>
      <div class="scroll-cue" id="scroll-cue" aria-hidden="true"><i></i><span>${e(t('scroll'))}</span></div>
    </div></section>

    <section class="visit"><div class="wrap">
      <h2>${e(t('s9_title'))}</h2><a class="btn primary lg" href="#book">${e(t('cta_book'))}${ic('arrow', 'flip')}</a>
      <div class="visit-cols">
        <div><h4>${e(t('hours_winter'))}</h4><p>${e(t('hours_sun_wed'))} <span class="nowrap" dir="ltr">9:00–17:00</span></p><p>${e(t('hours_thu_sat'))} <span class="nowrap" dir="ltr">10:00–18:00</span></p><p>${e(t('hours_tue'))}: ${e(t('closed'))}</p><a href="#plan">${e(t('nav_plan'))}</a></div>
        <div><h4>${e(t('nav_tickets'))}</h4><p>${e(t('t_resident'))} · ${U().money(3.5)}</p><p>${e(t('t_nonresident'))} · ${U().money(5)}</p><p>${e(t('t_infant'))} · ${e(t('t_free'))}</p><a href="#tickets">${e(t('details'))}</a></div>
        <div><h4>${e(t('nav_exhibitions'))}</h4><p>${e(SQ.exhibitions.slice(0, 4).map(g => ar ? g.name_ar : g.name).join(' · '))}</p><a href="#exhibitions">${e(t('all_galleries'))}</a></div>
      </div><p class="project-note">${e(t('s9_project'))}</p></div></section>`;
  }


  /* ---------------- sound (Web Audio, generated — no audio files) ----------------
     Off by default (browsers need a click). Ambient beds follow the scene,
     footsteps follow walking while the user scrolls, story events fire when
     the timeline crosses them going forward. */
  const Sound = (() => {
    let ctx = null, master, noise, gS, gI, on = false, lastStep = 0, birds = 0, prevIdx = -1, prevMins = 0;
    const N = { C5: 523.25, D5: 587.33, E5: 659.25, G5: 783.99, A5: 880, C6: 1046.5, E6: 1318.5, G4: 392, C4: 261.63, E4: 329.63 };
    function init() {
      ctx = new (window.AudioContext || window.webkitAudioContext)();
      master = ctx.createGain(); master.gain.value = 0; master.connect(ctx.destination);
      noise = ctx.createBuffer(1, ctx.sampleRate * 2, ctx.sampleRate); const d = noise.getChannelData(0); let last = 0;
      for (let i = 0; i < d.length; i++) { const w = Math.random() * 2 - 1; last = (last + .02 * w) / 1.02; d[i] = last * 3.5; }   // brown-ish noise
      // street bed
      const src = ctx.createBufferSource(); src.buffer = noise; src.loop = true; const lp = ctx.createBiquadFilter(); lp.type = 'lowpass'; lp.frequency.value = 600;
      gS = ctx.createGain(); gS.gain.value = 0; src.connect(lp).connect(gS).connect(master); src.start();
      // museum pad (soft major chord)
      gI = ctx.createGain(); gI.gain.value = 0; const lp2 = ctx.createBiquadFilter(); lp2.type = 'lowpass'; lp2.frequency.value = 1400; lp2.connect(gI).connect(master);
      [N.C4, N.E4, N.G4].forEach((f, i) => { const o = ctx.createOscillator(); o.type = 'triangle'; o.frequency.value = f; o.detune.value = (i - 1) * 4; const g = ctx.createGain(); g.gain.value = .05; o.connect(g).connect(lp2); o.start(); });
      birds = setInterval(() => { if (on && gS.gain.value > .015 && Math.random() < .3) chirp(); }, 5000);
    }
    const now = () => ctx.currentTime;
    function env(node, peak, a, r, t0) { const g = ctx.createGain(); g.gain.setValueAtTime(0, t0); g.gain.linearRampToValueAtTime(peak, t0 + a); g.gain.exponentialRampToValueAtTime(.0001, t0 + a + r); node.connect(g).connect(master); return g; }
    function tone(f, dur, type, vol, delay) { const t0 = now() + (delay || 0), o = ctx.createOscillator(); o.type = type || 'sine'; o.frequency.value = f; env(o, vol || .12, .008, dur, t0); o.start(t0); o.stop(t0 + dur + .05); }
    function burst(freq, q, vol, dur, delay) { const t0 = now() + (delay || 0), s = ctx.createBufferSource(); s.buffer = noise; const bp = ctx.createBiquadFilter(); bp.type = 'bandpass'; bp.frequency.value = freq; bp.Q.value = q; s.connect(bp); env(bp, vol, .004, dur, t0); s.start(t0, Math.random()); s.stop(t0 + dur + .05); }
    function chirp() { const t0 = now(), o = ctx.createOscillator(); o.type = 'sine'; o.frequency.setValueAtTime(2600, t0); o.frequency.exponentialRampToValueAtTime(3600, t0 + .08); o.frequency.exponentialRampToValueAtTime(2900, t0 + .16); env(o, .012, .01, .16, t0); o.start(t0); o.stop(t0 + .25); }
    const FX = {
      step: () => burst(700 + Math.random() * 500, 1.4, .5, .07),
      tick: () => tone(2200, .03, 'sine', .03),
      tap: () => tone(1500, .04, 'sine', .07),
      paid: () => { tone(N.E5, .18, 'sine', .1); tone(N.G5, .3, 'sine', .1, .1); },
      beep: () => { tone(N.A5, .09, 'sine', .05); tone(N.E6, .14, 'sine', .05, .1); },
      ding: () => { tone(N.C6, .5, 'sine', .09); tone(N.G5, .6, 'sine', .05, .02); },
      inside: () => [N.C5, N.E5, N.G5].forEach((f, i) => tone(f, .35, 'triangle', .09, i * .09)),
      whoosh: () => { const t0 = now(), s = ctx.createBufferSource(); s.buffer = noise; const bp = ctx.createBiquadFilter(); bp.type = 'bandpass'; bp.Q.value = .8; bp.frequency.setValueAtTime(250, t0); bp.frequency.exponentialRampToValueAtTime(2600, t0 + 1.1); s.connect(bp); env(bp, .06, .35, .9, t0); s.start(t0); s.stop(t0 + 1.4); },
      play: () => [N.C5, N.E5, N.G5, N.C6, N.G5, N.E5, N.G5, N.C6].forEach((f, i) => tone(f, .28, 'triangle', .08, i * .11)),
      reward: () => [N.E6, N.G5, N.C6, N.E6].forEach((f, i) => tone(f * (i === 3 ? 1.5 : 1), .25, 'sine', .06, i * .06)),
    };
    const EVENTS = [[.459, 'paid'], [.626, 'beep'], [.646, 'ding'], [.669, 'inside'], [.69, 'whoosh'],  [.96, 'reward']];
    return {
      toggle() {
        try { if (!ctx) init(); on = !on; ctx.resume && ctx.resume(); master.gain.setTargetAtTime(on ? .45 : 0, now(), .15); if (on) FX.tap(); } catch (_) { on = false; }
        return on;
      },
      update(p, prev, walking, moving, idx, mins) {
        if (!on || !ctx) return;
        gS.gain.setTargetAtTime(.045 * (1 - seg(p, .20, .32)), now(), .3);
        gI.gain.setTargetAtTime(0, now(), .4);
        const cadence = p > .84 ? .36 : .41;
        if (walking && moving && now() - lastStep > cadence) {  lastStep = now(); }
        if (p > prev) {
          EVENTS.forEach(([th, k]) => { if (prev < th && p >= th) FX[k](); });
          if (idx !== prevIdx && p > .34 && p < .49) FX.tap();
          if (mins > prevMins && p < .31) void 0;
        }
        prevIdx = idx; prevMins = mins;
      },
      destroy() { clearInterval(birds); try { ctx && ctx.close(); } catch (_) {} ctx = null; on = false; },
      isOn: () => on,
    };
  })();

  /* ---------------- master timeline ---------------- */
  // world x positions (1 unit = 1% of stage width)
  const GATE = 241, STAFF = 250, QX = [219, 208, 197, 186];
  const heroX = p => p < .2 ? lerp(12, 170, sio(seg(p, 0, .2))) : p < .52 ? 170 : p < .6 ? lerp(170, 230, sio(seg(p, .52, .6))) : p < .68 ? 230 : lerp(230, GATE, sio(seg(p, .68, .745)));
  const heroWalking = p => (p > .002 && p < .198) || (p > .522 && p < .598) || (p > .682 && p < .743);
  const CAPS = [['a', -1, .135], ['b', .175, .3], ['c', .325, .49], ['d', .52, .69], ['e', .765, .845], ['f', .875, 1.3]];

  function frame(p) {
    const prevP = lastP; lastP = p;
    const $ = id => document.getElementById(id), st = (el, k, v) => el && el.style.setProperty(k, v);
    const stage = $('stage'); if (!stage) return;
    const u = W / 100, mob = W < 700;
    const hx = heroX(p), cam = clamp(hx - (mob ? 14 : 24), 0, mob ? GATE - 70 : 176);
    // camera + parallax
    $('world').style.transform = `translate3d(${-cam * u}px,0,0)`;
    $('far').style.transform = `translate3d(${-cam * u * .25}px,0,0)`;
    // zoom: phone close-up, then through the gate
    const zPhone = sio(seg(p, .3, .36)) * (1 - sio(seg(p, .49, .54))), zGate = Math.pow(seg(p, .73, .86), 2.2);
    const z = 1 + zPhone * (mob ? .9 : .75) + zGate * 5.5;
    const ox = zGate > 0 ? (GATE - cam) * u : (hx - cam + 5) * u, oy = zGate > 0 ? H * .62 : H * .78;
    const zm = $('zoom'); zm.style.transformOrigin = `${ox}px ${oy}px`; zm.style.transform = `scale(${z})`;
    // entities
    stage.querySelectorAll('.ent').forEach(el => {
      const k = el.dataset.k; let x = 0, walking = false, fade = 1;
      if (k === 'hero') { x = hx; walking = heroWalking(p); fade = 1 - seg(p, .735, .755); }
      else if (k.startsWith('q')) x = QX[+k.slice(1)];
      else if (k === 'staff') x = STAFF;
      else if (k === 'passer0') { x = lerp(118, 30, seg(p, 0, .22)); walking = p < .218; }
      else if (k === 'passer1') { x = lerp(150, 70, seg(p, .02, .26)); walking = p > .02 && p < .258; }
      let extra = '';
      if (k === 'hero') { const g = sio(seg(p, .68, .745)); extra = ` translateY(${-g * H * .2}px) scale(${1 - g * .38})`; }
      el.style.transform = `translate3d(${x * u}px,0,0)${extra}`; el.style.opacity = fade;
      el.classList.toggle('walking', walking);
    });
    $('fam').classList.toggle('phone-up', (p > .3 && p < .5) || (p > .6 && p < .68));
    $('fam').classList.toggle('waiting', p > .2 && p < .3);
    stage.querySelector('.staff .grp').classList.toggle('scan', p > .6 && p < .67);
    // gate doors + light
    st($('gate'), '--open', io(seg(p, .69, .76)));
    st($('bloom'), '--o', seg(p, .78, .83) - seg(p, .86, .9));
    // interior
    const inside = seg(p, .83, .88);
    st($('inside'), '--o', inside);
    stage.querySelectorAll('.kid-run').forEach((k, i) => { const dir = i % 2 ? -1 : 1, base = [12, 70, 38, 84][i]; k.style.transform = `translate3d(${(base + dir * seg(p, .84, 1) * 14) * u}px,0,0) scaleX(${dir})`; k.firstElementChild.classList.toggle('walking', p > .842 && p < .998); });
    const fi = $('in-fam'); fi.style.transform = `translate3d(${lerp(-12, 26, sio(seg(p, .85, .97))) * u}px,0,0)`; fi.firstElementChild.classList.toggle('walking', p > .852 && p < .968);
    // veil for phone close-up
    st($('veil'), '--o', zPhone * .55); st(stage, '--lbl', 1 - Math.max(zPhone, seg(p, .71, .74)));
    // captions
    CAPS.forEach(([id, a, b]) => { const el = $('cap-' + id); const o = clamp(seg(p, a, a + .025) - seg(p, b - .025, b), 0, 1); st(el, '--o', o); st(el, '--ty', ((1 - o) * (p < a + .03 ? 14 : -14)) + 'px'); el.style.visibility = o > 0 ? 'visible' : 'hidden'; });
    // waiting clock
    const mins = Math.round(40 * io(seg(p, .19, .3)));
    st($('clock'), '--o', seg(p, .18, .2) - seg(p, .3, .32)); st($('clock'), '--r', mins * 6 + 'deg'); $('clock-n').textContent = mins;
    // phone booking
    const ph = $('phone'), pin = out(seg(p, .335, .375)), pout = io(seg(p, .49, .52));
    st(ph, '--o', Math.min(seg(p, .335, .36), 1 - pout)); st(ph, '--y', (lerp(40, 0, pin) + pout * 20) + '%'); st(ph, '--s', lerp(.8, 1, pin));
    const idx = p < .395 ? 0 : p < .42 ? 1 : p < .445 ? 2 : p < .465 ? 3 : p < .478 ? 4 : 5;
    ph.querySelectorAll('.scr').forEach(s => s.classList.toggle('on', +s.dataset.s === idx));
    const tk = seg(p, .422, .44), q1 = tk < .33 ? 1 : tk < .66 ? 2 : 3, q2 = tk > .9 ? 1 : 0;
    $('ph-q1').textContent = q1; $('ph-q2').textContent = q2; $('ph-vc').textContent = `${t('visitor_count')}: ${q1 + q2}`; $('ph-total').textContent = U().money(q1 * 3.5);
    $('paybtn').dataset.s = p < .452 ? 'a' : p < .459 ? 'b' : 'c';
    // check-in bubbles, anchored above staff / family (screen coords)
    const staffSX = (STAFF - cam) * u, heroSX = (hx - cam) * u;
    const sc = $('scan-card'); st(sc, '--o', seg(p, .605, .62) - seg(p, .69, .71)); sc.style.left = clamp(staffSX, 180, W - 150) + 'px';
    sc.classList.toggle('verified', p > .625); document.querySelectorAll('.st-flip').forEach(s => s.dataset.st = p > .668 ? 'inside' : p > .638 ? 'waiting' : 'confirmed');
    const pu = $('push'); st(pu, '--o', seg(p, .645, .655) - seg(p, .69, .7)); pu.style.left = clamp(heroSX + 6 * u, 170, W - 170) + 'px';
    // passport preview
    const pp = $('pp-mini'), pk = seg(p, .9, .96);
    st(pp, '--o', seg(p, .885, .91)); st(pp, '--y', ((1 - out(seg(p, .885, .92))) * 24) + 'px');
    pp.classList.toggle('answered', pk > .25); pp.classList.toggle('rewarded', pk >= 1);
    const pts = 90 + 20 * seg(pk, .25, .9); $('ppm-pts').textContent = Math.round(pts); st($('ppm-bar'), 'width', Math.min(100, pts) + '%');
    // controls
    st($('fp-fill'), '--k', p); let cur = 0; CHAPTERS.forEach((c, i) => { if (p >= c - .001) cur = i; });
    document.querySelectorAll('[data-chapter]').forEach((b, i) => { b.classList.toggle('on', i === cur); b.classList.toggle('done', i < cur); });
    st($('scroll-cue'), '--o', 1 - seg(p, 0, .03));
    Sound.update(p, prevP, heroWalking(p) || (p > .852 && p < .968), stage.classList.contains('is-moving'), idx, mins);
  }

  /* ---------------- layout: place static world items ---------------- */
  function layout() {
    const fr = document.getElementById('frame'); if (!fr) return;
    const r = fr.getBoundingClientRect(); W = r.width; H = r.height; const u = W / 100;
    fr.style.setProperty('--u', u + 'px');
    fr.querySelectorAll('[data-x]').forEach(el => { el.style.left = (+el.dataset.x * u) + 'px'; });
    frame(lastP);
  }

  /* ---------------- engine: pin + scrub ---------------- */
  let scrollRange = () => [0, 1];
  function mountFilm() {
    const sec = document.getElementById('film-section'); if (!sec) return;
    layout(); const ro = new ResizeObserver(layout); ro.observe(document.getElementById('frame')); cleanup.push(() => ro.disconnect());
    const stage = document.getElementById('stage');
    if (RM()) {                       // reduced motion: step through chapters, no scroll-linked motion
      sec.classList.add('rm'); let i = 0;
      const show = () => { frame(CHAPTERS[i] + (i === 5 ? .14 : .1)); };
      sec.querySelectorAll('[data-step]').forEach(b => b.onclick = () => { i = clamp(i + +b.dataset.step, 0, 5); show(); });
      sec.querySelectorAll('[data-chapter]').forEach(b => b.onclick = () => { i = +b.dataset.chapter; show(); });
      sec.querySelectorAll('[data-film=replay]').forEach(b => b.onclick = () => { i = 0; show(); });
      return show();
    }
    const sb = document.getElementById('film-sound');
    const paintSound = () => { const onNow = Sound.isOn(); sb.setAttribute('aria-pressed', onNow); sb.classList.toggle('on', onNow); sb.innerHTML = `${ic(onNow ? 'volume' : 'mute')}<span>${e(t(onNow ? 'sound_mute' : 'sound_play'))}</span>`; };
    sb.onclick = () => { Sound.toggle(); paintSound(); Sound.update(lastP, lastP, false, false, -1, 0); };
    cleanup.push(() => Sound.destroy());
    const LEN = W < 700 ? 6 : 9;
    let idle = 0; const moving = () => { stage.classList.add('is-moving'); clearTimeout(idle); idle = setTimeout(() => stage.classList.remove('is-moving'), 140); };
    if (window.gsap && window.ScrollTrigger) {
      gsap.registerPlugin(ScrollTrigger);
      const state = { p: 0 };
      const master = gsap.timeline({ scrollTrigger: { trigger: sec, start: 'top top', end: () => '+=' + Math.round(innerHeight * LEN), pin: true, scrub: 0.6, anticipatePin: 1, invalidateOnRefresh: true } });
      master.to(state, { p: 1, ease: 'none', duration: 1, onUpdate: () => { if (Math.abs(state.p - lastP) > 1e-5) moving(); frame(state.p); } });
      const trig = master.scrollTrigger; scrollRange = () => [trig.start, trig.end];
      cleanup.push(() => { trig.kill(true); master.kill(); });
    } else {
      sec.classList.add('sticky'); sec.style.height = (LEN + 1) * 100 + 'vh';
      scrollRange = () => { const top = sec.getBoundingClientRect().top + scrollY; return [top, top + sec.offsetHeight - innerHeight]; };
      let raf = 0, cur = 0, target = 0;
      const read = () => { const [a, b] = scrollRange(); target = clamp((scrollY - a) / Math.max(1, b - a), 0, 1); if (!raf) raf = requestAnimationFrame(step); };
      const step = () => { cur += (target - cur) * .14; if (Math.abs(target - cur) < .0002) cur = target; if (cur !== lastP) moving(); frame(cur); raf = cur !== target ? requestAnimationFrame(step) : 0; };
      addEventListener('scroll', read, { passive: true }); addEventListener('resize', read); read();
      cleanup.push(() => { removeEventListener('scroll', read); removeEventListener('resize', read); cancelAnimationFrame(raf); });
    }
    frame(0);
    const goTo = (p, smooth) => { const [a, b] = scrollRange(); scrollTo({ top: a + (b - a) * p + 2, behavior: smooth ? 'smooth' : 'auto' }); };
    sec.querySelectorAll('[data-chapter]').forEach(b => b.onclick = () => goTo(CHAPTERS[+b.dataset.chapter] + .01, true));
    sec.querySelectorAll('[data-film=replay]').forEach(b => b.onclick = () => goTo(0, true));
  }

  SQ.confetti = el => { if (el && el.animate && !RM()) el.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.015)' }, { transform: 'scale(1)' }], { duration: 500 }); };
  SQ.showExhibit = slug => {
    const g = SQ.exhibitions.find(x => x.slug === slug); if (!g) return; const ar = SQ.lang === 'ar', c = SQ.galleryCats[g.cat];
    SQ.config.media['ex-' + g.slug] = SQ.config.media['ex-' + g.slug] || { local: `assets/images/exhibits/${g.slug}.jpg`, label: g.name, label_ar: g.name_ar, tone: ['sky', 'sun', 'mint', 'coral'][g.slug.length % 4] };
    U().modal(`<div class="ex-detail"><div class="ex-art">${U().media('ex-' + g.slug, g.name, 'fill')}</div><p class="eyebrow">${e(ar ? c[1] : c[0])}</p><h2>${e(ar ? g.name_ar : g.name)}</h2><p class="muted">${e(ar ? g.name : g.name_ar)}</p><a class="btn ghost" href="https://cmj.jo/?lang=${ar ? 'ar' : 'en'}" target="_blank" rel="noopener">cmj.jo${ic('arrow', 'flip')}</a></div>`, { label: g.name });
  };
  SQ.landing = {
    render,
    mount() {
      SQ.landing.unmount(); mountFilm();
      const nav = document.getElementById('nav'), onS = () => nav && nav.classList.toggle('scrolled', scrollY > 10);
      addEventListener('scroll', onS, { passive: true }); onS(); cleanup.push(() => removeEventListener('scroll', onS));
    },
    unmount() { cleanup.forEach(fn => { try { fn(); } catch (_) {} }); cleanup = []; lastP = 0; },
    refreshTry() {},
    debug: () => ({ p: lastP }),
  };
})();
