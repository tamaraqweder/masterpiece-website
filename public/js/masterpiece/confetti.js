/*
  Masterpiece — party-popper confetti for the Adventure Passport.
  Frontend only: when a child submits an answer we remember which challenge
  it was (sessionStorage). After the page reloads, if that challenge is shown
  as correct (.vk-quiz.is-right) we fire two confetti cannons + a cheer badge.
*/
(function () {
  'use strict';

  var KEY = 'vk-answered-challenge';
  var COLORS = ['#ffda76', '#f2b632', '#b9ddf5', '#2f6e9e', '#bce5d0', '#2c7a57', '#ffb5a7', '#b9503c', '#ffffff', '#243247'];
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1) remember the challenge on submit
  document.addEventListener('submit', function (ev) {
    var form = ev.target;
    if (!form || !form.matches || !form.matches('[data-answer-form]')) return;
    try { sessionStorage.setItem(KEY, form.getAttribute('data-answer-form')); } catch (e) {}
  }, true);

  // 2) on load, celebrate if that challenge is now correct
  function check() {
    var id = null;
    try { id = sessionStorage.getItem(KEY); sessionStorage.removeItem(KEY); } catch (e) {}
    if (!id) return;
    var card = document.querySelector('.vk-quiz[data-challenge="' + CSS.escape(id) + '"]');
    if (!card) return;
    card.scrollIntoView({ block: 'center', behavior: reduce ? 'auto' : 'smooth' });
    if (!card.classList.contains('is-right')) return;
    card.classList.add('vk-celebrate');
    cheer();
    if (!reduce) setTimeout(fire, 250);
  }

  function cheer() {
    var ar = (document.documentElement.lang || '').indexOf('ar') === 0;
    var b = document.createElement('div');
    b.className = 'vk-cheer';
    b.setAttribute('role', 'status');
    b.innerHTML = '<span class="vk-cheer-emoji" aria-hidden="true">🎉</span><strong>' +
      (ar ? 'أحسنت! إجابة صحيحة' : 'Awesome! Correct answer') + '</strong>';
    document.body.appendChild(b);
    setTimeout(function () { b.classList.add('out'); }, 2600);
    setTimeout(function () { b.remove(); }, 3300);
  }

  window.vkConfetti = fire; // handy for testing in the console

  function fire() {
    var c = document.createElement('canvas');
    c.className = 'vk-confetti';
    c.setAttribute('aria-hidden', 'true');
    document.body.appendChild(c);
    var ctx = c.getContext('2d');
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var W, H;
    function size() { W = innerWidth; H = innerHeight; c.width = W * dpr; c.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
    size(); addEventListener('resize', size);

    var parts = [];
    function cannon(x, y, dir, n) {
      for (var i = 0; i < n; i++) {
        var ang = (-90 + dir * (18 + Math.random() * 40)) * Math.PI / 180;
        var sp = 13 + Math.random() * 15;
        parts.push(make(x, y, Math.cos(ang) * sp, Math.sin(ang) * sp));
      }
    }
    function make(x, y, vx, vy) {
      var shape = Math.random();
      return {
        x: x, y: y, vx: vx, vy: vy,
        w: 7 + Math.random() * 7, h: 4 + Math.random() * 6,
        rot: Math.random() * 6.28, vr: (Math.random() - .5) * .35,
        tilt: Math.random() * 6.28, vt: .05 + Math.random() * .12,
        col: COLORS[(Math.random() * COLORS.length) | 0],
        shape: shape < .55 ? 'rect' : shape < .8 ? 'circle' : shape < .93 ? 'ribbon' : 'star',
        life: 0, max: 220 + Math.random() * 120
      };
    }

    // three waves: corners, then the centre, then a shower from the top
    cannon(0, H, 1, 180);
    cannon(W, H, -1, 180);
    setTimeout(function () {
      for (var i = 0; i < 140; i++) {
        var a = Math.random() * 6.28, sp = 6 + Math.random() * 12;
        parts.push(make(W / 2, H * .45, Math.cos(a) * sp, Math.sin(a) * sp - 6));
      }
    }, 380);
    setTimeout(function () {
      for (var i = 0; i < 160; i++) parts.push(make(Math.random() * W, -20 - Math.random() * 120, (Math.random() - .5) * 3, 2 + Math.random() * 3));
    }, 800);

    function star(r) {
      ctx.beginPath();
      for (var i = 0; i < 10; i++) {
        var rr = i % 2 ? r * .45 : r, a = i * Math.PI / 5 - Math.PI / 2;
        ctx.lineTo(Math.cos(a) * rr, Math.sin(a) * rr);
      }
      ctx.closePath(); ctx.fill();
    }

    var start = performance.now();
    (function tick(now) {
      ctx.clearRect(0, 0, W, H);
      for (var i = parts.length - 1; i >= 0; i--) {
        var p = parts[i];
        p.vx *= .985; p.vy = p.vy * .985 + .32;
        p.x += p.vx + Math.sin(p.tilt) * .8; p.y += p.vy;
        p.rot += p.vr; p.tilt += p.vt; p.life++;
        var fade = p.life > p.max - 40 ? Math.max(0, (p.max - p.life) / 40) : 1;
        if (p.y > H + 40 || p.life > p.max) { parts.splice(i, 1); continue; }
        ctx.save();
        ctx.globalAlpha = fade;
        ctx.translate(p.x, p.y); ctx.rotate(p.rot);
        ctx.fillStyle = p.col;
        var sx = Math.cos(p.tilt);
        if (p.shape === 'rect') ctx.fillRect(-p.w / 2, -p.h / 2 * sx, p.w, p.h * sx || .5);
        else if (p.shape === 'circle') { ctx.beginPath(); ctx.ellipse(0, 0, p.w / 2.4, Math.abs(p.w / 2.4 * sx) + .5, 0, 0, 6.28); ctx.fill(); }
        else if (p.shape === 'ribbon') { ctx.fillRect(-1.6, -p.w, 3.2, p.w * 2 * Math.abs(sx) + 2); }
        else star(p.w / 1.4);
        ctx.restore();
      }
      if (parts.length || now - start < 1000) requestAnimationFrame(tick);
      else { removeEventListener('resize', size); c.remove(); }
    })(start);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', check);
  else check();
})();
