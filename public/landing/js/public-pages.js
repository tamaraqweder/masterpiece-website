/* =========================================================================
   Masterpiece — public pages (about, exhibitions, plan, tickets, faq, contact)
   Same data sources and behaviour as before (SQ.config, SQ.exhibitions,
   SQ.programs, SQ.rules, SQ.faq, SQ.ticketTypes from the database),
   redesigned markup. Styles: landing/css/masterpiece.css
   ========================================================================= */
(function () {
  const t = (k, v) => SQ.t(k, v), U = () => SQ.ui;
  const e = v => SQ.ui.esc(v);
  const ar = () => SQ.lang === 'ar';
  const L = (en, a) => (ar() ? a : en);
  const ic = (n, c) => U().icon(n, c);
  const A = p => (SQ.asset ? SQ.asset(p) : '/' + p);
  const V = SQ.views = SQ.views || {};
  const PROG_IMG = ['families.jpg', 'outreach.jpg', 'academy.jpg', 'online.png', 'birthdays.jpg', 'mobile.jpg', 'consultancy.jpg', 'children-month.png'];
  const exImg = slug => A('landing/images/exhibits/' + slug + '.jpg');
  const pic = (path, alt, eager) => `<img src="${e(A('landing/images/' + path))}" alt="${e(alt || '')}" ${eager ? '' : 'loading="lazy"'} decoding="async">`;
  const cat = g => { const c = SQ.galleryCats[g.cat]; return c ? c[ar() ? 1 : 0] : ''; };

  const cta = (o) => `
    <section class="pg-cta tone-${o.tone || 'ink'}">
      <div class="wrap pg-cta-in" data-rv>
        <p class="mp-script xl" aria-hidden="true">${e(o.script)}</p>
        <div class="pg-cta-txt"><h2>${e(o.title)}</h2>${o.text ? `<p>${e(o.text)}</p>` : ''}</div>
        <div class="mp-row">${o.btns.map(([href, label, cls, ext]) => `<a class="btn ${cls || 'primary'} lg" href="${href}" ${ext ? 'target="_blank" rel="noopener"' : ''}>${e(label)}${cls === 'ghost-light' ? '' : ic('arrow', 'flip')}</a>`).join('')}</div>
      </div>
    </section>`;

  /* ------------------------------ ABOUT ------------------------------ */
  V.about = () => ({
    html: `
    <div class="pg pg-about cmj-about">
      <section class="ab-hero">
        <div class="wrap ab-hero-grid">
          <div class="ab-copy" data-rv>
            <p class="mp-script" aria-hidden="true">${L('Since 2007', 'منذ 2007')}</p>
            <h1 data-split>${L('Little minds. Big discoveries.', 'عقول صغيرة. اكتشافات كبيرة.')}</h1>
            <p class="pg-lead">${e(t('about_lead'))}</p>
            <div class="mp-row"><a class="btn primary lg" href="#exhibitions">${e(t('nav_exhibitions'))}${ic('arrow', 'flip')}</a><a class="btn ghost lg" href="#plan">${e(t('nav_plan'))}</a></div>
          </div>
          <div class="ab-collage" aria-hidden="true">
            <figure class="ab-ph a" data-par="-.05">${pic('exhibits/air-flight.jpg', '', true)}</figure>
            <figure class="ab-ph b" data-par=".06">${U().media('outdoor', '', 'fill')}</figure>
            <figure class="ab-ph c" data-par="-.03"><img src="${e(A('landing/images/programs/families.jpg'))}" alt="" loading="lazy"></figure>
            <span class="ab-stamp"><svg viewBox="0 0 120 120" dir="ltr"><defs><path id="abc" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0"/></defs><text><textPath href="#abc">${L('Learning through play · Learning through play · ', 'نتعلّم باللعب · نتعلّم باللعب · ')}</textPath></text></svg><b>${ic('star')}</b></span>
          </div>
        </div>
        <div class="wrap ab-nums">
          <div data-rv><b data-count="${SQ.exhibitions.length}">${SQ.exhibitions.length}</b><span>${e(t('nav_exhibitions'))}</span></div>
          <div data-rv><b>2007</b><span>${L('Year opened', 'سنة الافتتاح')}</span></div>
          <div data-rv><b>${L('Amman', 'عمّان')}</b><span>${L('Jordan', 'الأردن')}</span></div>
          <div data-rv><b data-count="${SQ.programs.length}">${SQ.programs.length}</b><span>${e(t('programs'))}</span></div>
        </div>
      </section>

      <section class="ab-story">
        <div class="wrap ab-story-grid">
          <figure class="ab-story-ph" data-rv="img"><img src="${e(A('landing/images/museum.png'))}" alt="${e(ar() ? SQ.config.museum.name_ar : SQ.config.museum.name_en)}" loading="lazy"></figure>
          <div class="ab-story-txt" data-rv>
            <span class="pg-kick">${L('Our story', 'قصتنا')}</span>
            <h2>${e(t('about_title'))}</h2>
            <p>${e(t('about_p2'))}</p>
            <a class="btn ghost" href="${SQ.config.museum.website}" target="_blank" rel="noopener">${ic('globe')}${e(t('official_site'))}</a>
          </div>
        </div>
      </section>

      <section class="ab-progs">
        <div class="wrap">
          <div class="pg-head" data-rv><span class="pg-kick">${L('What we do', 'ماذا نقدّم')}</span><h2>${e(t('programs'))}</h2></div>
          <ol class="ab-list" id="ab-list">
            ${SQ.programs.map((p, i) => `<li data-rv><span class="ab-n">${String(i + 1).padStart(2, '0')}</span><span class="ab-name">${e(ar() ? p[1] : p[0])}</span><span class="ab-thumb"><img src="${e(A('landing/images/programs/' + PROG_IMG[i]))}" alt="" loading="lazy"></span></li>`).join('')}
          </ol>
          <figure class="ab-float" id="ab-float" aria-hidden="true"><img alt=""></figure>
        </div>
      </section>

      <section class="ab-mobile">
        <div class="ab-mobile-ph" data-par=".05">${pic('programs/mobile.jpg', ar() ? 'متحف الأطفال المتنقل' : 'Mobile Children’s Museum')}</div>
        <div class="wrap"><div class="ab-mobile-card" data-rv>
          <span class="pg-kick">${L('On the road', 'على الطريق')}</span>
          <h2>${L('Mobile Children’s Museum', 'متحف الأطفال المتنقل')}</h2>
          <p>${L('The museum travels to children across Jordan, bringing hands-on exhibits to schools and communities.', 'يصل المتحف إلى الأطفال في أنحاء الأردن، حاملاً المعروضات التفاعلية إلى المدارس والمجتمعات.')}</p>
          <a class="btn primary" href="#plan">${e(t('plan_title'))}</a>
        </div></div>
      </section>
      ${cta({ script: L('Come and play', 'تعالوا والعبوا'), title: L('Ready to explore?', 'جاهزون للاستكشاف؟'), text: L('Start with the galleries, then pick a time to visit.', 'ابدأ بالقاعات، ثم اختر موعد زيارتك.'), btns: [['#exhibitions', t('nav_exhibitions'), 'sun'], ['#tickets', t('nav_tickets'), 'ghost-light']] })}
    </div>`,
    mount() {
      const list = document.getElementById('ab-list'), fl = document.getElementById('ab-float');
      if (!list || !fl || matchMedia('(hover: none)').matches) return;
      const img = fl.querySelector('img');
      list.addEventListener('pointermove', ev => { const li = ev.target.closest('li'); if (!li) return; const src = li.querySelector('img').src; if (img.src !== src) img.src = src; const r = list.getBoundingClientRect(); fl.style.transform = `translate3d(${ev.clientX - r.left}px,${ev.clientY - r.top}px,0)`; fl.classList.add('on'); });
      list.addEventListener('pointerleave', () => fl.classList.remove('on'));
    }
  });

  /* ------------------------------ EXHIBITIONS ------------------------------ */
  V.exhibitions = () => {
    const cats = Object.keys(SQ.galleryCats);
    const strip = SQ.exhibitions.slice(0, 12);
    return {
      html: `
      <div class="pg pg-ex cmj-exhibitions">
        <section class="exh-hero">
          <div class="wrap exh-hero-in">
            <div class="exh-copy" data-rv>
              <p class="mp-script" aria-hidden="true">${L('A world of discovery', 'عالم من الاكتشاف')}</p>
              <h1 data-split>${L('What will you discover today?', 'ماذا ستكتشف اليوم؟')}</h1>
              <p class="pg-lead">${e(t('exhibitions_lead'))}</p>
            </div>
            <div class="exh-side" data-rv>
              <div class="exh-count"><b data-count="${SQ.exhibitions.length}">${SQ.exhibitions.length}</b><span>${e(t('nav_exhibitions'))}</span></div>
              <a class="btn primary lg" href="#exhibitions" id="ex-explore">${L('Start exploring', 'ابدأ الاستكشاف')}${ic('arrow', 'flip')}</a>
            </div>
          </div>
          <div class="exh-mq" aria-hidden="true"><div class="exh-mq-track">
            ${[0, 1].map(() => strip.map(g => `<figure><img src="${e(exImg(g.slug))}" alt="" loading="lazy" onerror="this.parentNode.remove()"><figcaption>${e(ar() ? g.name_ar : g.name)}</figcaption></figure>`).join('')).join('')}
          </div></div>
        </section>

        <section class="exh-disc" id="ex-discovery">
          <div class="wrap">
            <div class="pg-head" data-rv><span class="pg-kick">${L('All galleries', 'كل القاعات')}</span><h2>${e(t('exhibitions_title'))}</h2></div>
            <div class="exh-bar">
              <label class="exh-search">${ic('search')}<input type="search" id="ex-q" placeholder="${e(t('search_galleries'))}" aria-label="${e(t('search_galleries'))}"></label>
              <div class="exh-chips" id="ex-cats" role="group">
                <button class="chip on" data-cat="" aria-pressed="true">${e(t('all'))}</button>
                ${cats.map(c => `<button class="chip" data-cat="${e(c)}" aria-pressed="false">${e(SQ.galleryCats[c][ar() ? 1 : 0])}</button>`).join('')}
              </div>
            </div>
            <p class="exh-results" id="ex-results" aria-live="polite"></p>
            <div class="exh-grid" id="ex-grid"></div>
          </div>
        </section>

        <section class="exh-fac">
          <div class="wrap">
            <div class="pg-head" data-rv><span class="pg-kick">${L('Take a break', 'استراحة')}</span><h2>${e(t('facilities'))}</h2></div>
            <div class="exh-fac-grid">
              <figure class="exh-fac-tile" data-rv="img"><img src="${e(A('landing/images/facilities/restaurant.png'))}" alt="" loading="lazy"><figcaption>${ic('heart')}${L('The Restaurant', 'المطعم')}</figcaption></figure>
              <figure class="exh-fac-tile" data-rv="img"><img src="${e(A('landing/images/facilities/shop.png'))}" alt="" loading="lazy"><figcaption>${ic('cart')}${L('The Museum’s Shop', 'دكّان المتحف')}</figcaption></figure>
              <figure class="exh-fac-tile wide" data-rv="img">${U().media('outdoor', ar() ? 'منطقة اللعب الخارجية' : 'Outdoor Play Area', 'fill')}<figcaption>${ic('sun')}${L('Outdoor Play Area', 'منطقة اللعب الخارجية')}</figcaption></figure>
            </div>
          </div>
        </section>
        ${cta({ tone: 'sky', script: L('Your turn', 'دورك'), title: L('Found your favourite hall?', 'وجدت قاعتك المفضلة؟'), text: L('Check opening hours and visitor guidelines before you come.', 'اطّلع على أوقات الدوام وتعليمات الزيارة قبل حضورك.'), btns: [['#plan', t('nav_plan'), 'primary'], ['#tickets', t('nav_tickets'), 'ghost']] })}
      </div>`,
      mount() {
        let catSel = '';
        const draw = () => {
          const q = document.getElementById('ex-q').value.trim().toLowerCase();
          const list = SQ.exhibitions.filter(g => (!catSel || g.cat === catSel) && (!q || g.name.toLowerCase().includes(q) || g.name_ar.includes(q)));
          document.getElementById('ex-results').textContent = ar() ? `${list.length} من المعروضات` : `${list.length} exhibitions`;
          document.getElementById('ex-grid').innerHTML = list.length ? list.map((g, i) => `
            <button class="exh-card ${i % 7 === 0 ? 'big' : ''}" data-ex="${e(g.slug)}" data-tilt style="--h:${g.hue}">
              <span class="exh-card-img"><img src="${e(exImg(g.slug))}" alt="${e(g.name)}" loading="lazy" decoding="async" onerror="this.remove()"><span class="exh-ic">${ic(g.icon)}</span></span>
              <span class="exh-card-txt"><small>${e(cat(g))}</small><b>${e(ar() ? g.name_ar : g.name)}</b><span>${e(ar() ? g.name : g.name_ar)}</span></span>
              <span class="exh-go" aria-hidden="true">${ic('arrow', 'flip')}</span>
            </button>`).join('') : U().empty(t('no_results'));
          SQ.motion && SQ.motion.refresh();
        };
        document.getElementById('ex-q').oninput = draw;
        document.getElementById('ex-cats').onclick = ev => {
          const b = ev.target.closest('[data-cat]'); if (!b) return;
          catSel = b.dataset.cat;
          document.querySelectorAll('#ex-cats .chip').forEach(c => { c.classList.toggle('on', c === b); c.setAttribute('aria-pressed', String(c === b)); });
          draw();
        };
        document.getElementById('ex-grid').onclick = ev => { const b = ev.target.closest('[data-ex]'); if (b) SQ.showExhibit(b.dataset.ex); };
        document.getElementById('ex-explore').onclick = ev => { ev.preventDefault(); document.getElementById('ex-discovery').scrollIntoView({ block: 'start', behavior: 'smooth' }); };
        draw();
      }
    };
  };

  /* ------------------------------ PLAN ------------------------------ */
  V.plan = () => {
    const M = SQ.config.museum, now = new Date(), today = SQ.hoursFor(now);
    const day = now.toLocaleDateString(ar() ? 'ar-JO-u-nu-latn' : 'en-GB', { weekday: 'long', day: 'numeric', month: 'long' });
    return {
      html: `
      <div class="pg pg-plan cmj-plan">
        <section class="pl-hero">
          <div class="wrap pl-hero-grid">
            <div class="pl-copy" data-rv>
              <p class="mp-script" aria-hidden="true">${L('See you there', 'نراك هناك')}</p>
              <h1 data-split>${L('Plan your visit', 'خطط لزيارتك')}</h1>
              <p class="pg-lead">${L('Get ready for a day full of fun, discovery and learning at the Children’s Museum Jordan.', 'استعد ليوم مليء بالمرح والاكتشاف والتعلم في متحف الأطفال الأردني.')}</p>
              <div class="mp-row"><a class="btn primary lg" href="#book">${e(t('nav_book'))}${ic('arrow', 'flip')}</a><a class="btn ghost lg" href="${M.maps}" target="_blank" rel="noopener">${ic('map')}${e(t('directions'))}</a></div>
            </div>
            <div class="pl-art">
              <div class="pl-photo" data-par="-.04">${pic('exhibits/once-upon.jpg', '', true)}</div>
              <div class="pl-today ${today ? 'open' : 'closed'}" data-tilt data-rv>
                <small>${L('Today', 'اليوم')} · ${e(day)}</small>
                <b>${today ? L('Open', 'مفتوح') : L('Closed', 'مغلق')}</b>
                ${today ? `<span dir="ltr">${today[0]}:00 – ${today[1]}:00</span>` : `<span>${L('See you tomorrow', 'نراك غدًا')}</span>`}
                <i class="pl-perf" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </section>

        <section class="pl-hours">
          <div class="wrap">
            <div class="pg-head" data-rv><span class="pg-kick">${L('When to come', 'متى تزورنا')}</span><h2>${e(t('hours_title'))}</h2></div>
            <div class="pl-hours-grid">
              ${M.hours.map((h, i) => `<article class="pl-season s${i}" data-rv>
                <h3>${e(t(h.k))}</h3>${h.range ? `<p class="pl-range" dir="ltr">${e(h.range)}</p>` : '<p class="pl-range">&nbsp;</p>'}
                <dl>${h.rows.map(r => `<div><dt>${e(t(r[0]))}</dt><dd dir="ltr">${r[1] === 'closed' ? e(t('closed')) : e(r[1])}</dd></div>`).join('')}</dl>
              </article>`).join('')}
            </div>
            <p class="pl-note">${ic('info')}<span>${e(t('hours_note'))} <a href="${M.visitPage}" target="_blank" rel="noopener">cmj.jo</a></span></p>
          </div>
        </section>

        <section class="pl-rules">
          <div class="wrap pl-rules-grid">
            <div class="pg-head" data-rv><span class="pg-kick">${L('Good to know', 'معلومات مهمة')}</span><h2>${e(t('rules_title'))}</h2></div>
            <ol class="pl-rule-list">${SQ.rules.map((r, i) => `<li data-rv><span>${String(i + 1).padStart(2, '0')}</span><p>${e(ar() ? r[1] : r[0])}</p></li>`).join('')}</ol>
          </div>
        </section>

        <section class="pl-where">
          <div class="wrap pl-where-grid">
            <div class="pl-where-card" data-rv>
              <span class="pg-kick">${L('Find your way', 'كيف تصل إلينا')}</span>
              <h2>${L('Amman, Jordan', 'عمّان، الأردن')}</h2>
              <p class="pl-line">${ic('map')}<span><b>${e(t('address'))}</b>${e(ar() ? M.address_ar : M.address_en)}</span></p>
              <p class="pl-line">${ic('phone')}<span><b>${e(t('phone'))}</b><a href="${M.phoneHref}" dir="ltr">${e(M.phone)}</a></span></p>
              <a class="btn primary" href="${M.maps}" target="_blank" rel="noopener">${e(t('directions'))}${ic('arrow', 'flip')}</a>
            </div>
            <figure class="pl-where-ph" data-rv="img"><img src="${e(A('landing/images/museum.png'))}" alt="${e(ar() ? M.name_ar : M.name_en)}" loading="lazy"><span class="pl-pin">${ic('map')}</span></figure>
          </div>
        </section>
        ${cta({ tone: 'sun', script: L('Adventure awaits', 'المغامرة بانتظارك'), title: L('Ready for an adventure?', 'جاهزون للمغامرة؟'), text: L('Start your journey into a world of discovery and fun.', 'ابدأ رحلتك في عالم من الاكتشاف والمرح.'), btns: [['#book', t('nav_book'), 'primary'], ['#tickets', t('nav_tickets'), 'ghost']] })}
      </div>`
    };
  };

  /* ------------------------------ TICKETS ------------------------------ */
  V.tickets = () => {
    const tickets = SQ.ticketTypes || [];
    const bookingUrl = A('visitor/booking');
    const price = k => Number(k.price) === 0 ? `<b>${L('Free', 'مجاني')}</b>` : `<b dir="ltr">${Number(k.price).toFixed(3).replace(/\.?0+$/, '')}</b><span>${L('JOD', 'د.أ')}</span>`;
    return {
      html: `
      <div class="pg pg-tickets cmj-tickets">
        <section class="tk-hero">
          <div class="wrap tk-hero-grid">
            <div class="tk-copy" data-rv>
              <p class="mp-script" aria-hidden="true">${L('Admit one', 'تذكرة دخول')}</p>
              <h1 data-split>${L('Your ticket to adventure', 'تذكرتك إلى عالم المرح')}</h1>
              <p class="pg-lead">${L('Discover a world of learning, creativity and fun.', 'استمتع بتجربة مليئة بالاكتشاف والتعلم والمرح.')}</p>
              <a class="btn primary lg" href="${bookingUrl}">${e(t('nav_book'))}${ic('arrow', 'flip')}</a>
            </div>
            <div class="tk-stage" aria-hidden="true">
              <div class="tk-obj" data-tilt="14">
                <div class="tk-obj-main"><span class="mp-script sm">${L("Children's Museum", 'متحف الأطفال')}</span><b>${L('Admit one', 'تذكرة دخول')}</b><small>CMJ Q · Amman</small></div>
                <div class="tk-obj-stub">${U().qr('SQ-CMJQ-ADMIT-ONE', 96)}</div>
              </div>
              <span class="tk-blob a"></span><span class="tk-blob b"></span>
            </div>
          </div>
        </section>

        <section class="tk-list">
          <div class="wrap">
            <div class="pg-head" data-rv><span class="pg-kick">${L('Admission', 'الدخول')}</span><h2>${L('Admission tickets', 'تذاكر الدخول')}</h2><p>${L('Explore the available tickets for your next visit.', 'اختر التذاكر المناسبة لزيارتك القادمة.')}</p></div>
            <div class="tk-rows">
              ${tickets.length ? tickets.map((k, i) => `
                <article class="tk-row c${i % 4}" data-rv>
                  <span class="tk-ic">${ic(Number(k.price) === 0 ? 'star' : 'users')}</span>
                  <div class="tk-info"><h3>${e(k.name)}</h3>${k.description ? `<p>${e(k.description)}</p>` : ''}</div>
                  <div class="tk-price">${price(k)}</div>
                  <a class="tk-book" href="${bookingUrl}">${L('Book your visit', 'احجز زيارتك')}${ic('arrow', 'flip')}</a>
                </article>`).join('') : U().empty(L('No tickets available at the moment', 'لا توجد تذاكر متاحة حالياً'))}
            </div>
          </div>
        </section>

        <section class="tk-how">
          <div class="wrap">
            <div class="pg-head" data-rv><span class="pg-kick">CMJ Q</span><h2>${L('How booking works', 'كيف يعمل الحجز')}</h2></div>
            <ol class="tk-steps">
              ${[[ 'calendar', L('Pick a time slot', 'اختر موعدًا'), L('Choose the day and the time that suits your family.', 'اختر اليوم والوقت المناسبين لعائلتك.')],
                 ['card', L('Choose tickets and pay', 'اختر التذاكر وادفع'), L('Add every visitor, then pay securely online.', 'أضف كل الزوار ثم ادفع بأمان عبر الإنترنت.')],
                 ['qr', L('Show one QR', 'اعرض رمزًا واحدًا'), L('One booking number and one QR code cover the whole group.', 'رقم حجز واحد ورمز واحد يغطيان المجموعة كلها.')]].map(([i, h, p], n) => `<li data-rv><span class="tk-step-n">${n + 1}</span>${ic(i)}<h3>${e(h)}</h3><p>${e(p)}</p></li>`).join('')}
            </ol>
          </div>
        </section>
        ${cta({ tone: 'mint', script: L('Before you go', 'قبل أن تأتي'), title: L('Make the most of your visit', 'خطط ليومك معنا'), text: L('Explore opening hours and visitor guidelines.', 'تعرف على أوقات الدوام وتعليمات الزيارة.'), btns: [['#plan', L('Plan your visit', 'خطط لزيارتك'), 'primary'], ['#faq', t('nav_faq'), 'ghost']] })}
      </div>`
    };
  };

  /* ------------------------------ FAQ ------------------------------ */
  V.faq = () => ({
    html: `
      <div class="pg pg-faq cmj-faq">
        <section class="fq-hero">
          <span class="fq-mark" aria-hidden="true">?</span>
          <div class="wrap fq-hero-in" data-rv>
            <p class="mp-script" aria-hidden="true">${L('Ask us anything', 'اسألنا أي شيء')}</p>
            <h1 data-split>${L('How can we help you?', 'كيف يمكننا مساعدتك؟')}</h1>
            <p class="pg-lead">${L('Find answers to frequently asked questions about your museum visit.', 'إجابات على الأسئلة الأكثر شيوعاً حول زيارتك للمتحف.')}</p>
            <label class="fq-search">${ic('search')}<input id="faq-search" type="search" aria-label="${L('Search questions', 'البحث عن سؤال')}" placeholder="${L('Search for a question…', 'ابحث عن سؤال…')}"></label>
          </div>
        </section>
        <section class="fq-body">
          <div class="wrap fq-grid">
            <div class="faq-list">
              ${SQ.faq.map((f, i) => `
                <details class="faq-item" ${i === 0 ? 'open' : ''} data-rv>
                  <summary><span class="faq-number">${String(i + 1).padStart(2, '0')}</span><h3>${e(ar() ? f[1] : f[0])}</h3><span class="faq-toggle">${ic('plus')}</span></summary>
                  <div class="faq-answer"><p>${e(ar() ? f[3] : f[2])}</p></div>
                </details>`).join('')}
              <div id="faq-no-results" class="faq-no-results" hidden>${L('No matching questions found.', 'لم يتم العثور على نتائج.')}</div>
            </div>
            <aside class="fq-aside" data-rv>
              <span class="pg-kick">${L('Still curious?', 'ما زال لديك سؤال؟')}</span>
              <h2>${L('Still have a question?', 'هل لديك سؤال آخر؟')}</h2>
              <p>${L('We are happy to help with your questions.', 'يسعدنا مساعدتك والإجابة عن استفساراتك.')}</p>
              <a class="btn primary" href="#contact">${L('Contact us', 'تواصل معنا')}${ic('arrow', 'flip')}</a>
              <a class="fq-phone" href="${SQ.config.museum.phoneHref}">${ic('phone')}<span dir="ltr">${e(SQ.config.museum.phone)}</span></a>
            </aside>
          </div>
        </section>
      </div>`,
    mount() {
      const search = document.getElementById('faq-search');
      const items = document.querySelectorAll('.cmj-faq .faq-item');
      const noResults = document.getElementById('faq-no-results');
      search.addEventListener('input', () => {
        const query = search.value.trim().toLowerCase(); let visible = 0;
        items.forEach(item => { const match = item.textContent.toLowerCase().includes(query); item.hidden = !match; if (match) visible++; });
        noResults.hidden = visible !== 0;
      });
      items.forEach(item => item.addEventListener('toggle', () => { if (item.open) items.forEach(o => { if (o !== item) o.open = false; }); }));
    }
  });

  /* ------------------------------ CONTACT ------------------------------ */
  V.contact = () => {
    const M = SQ.config.museum;
    const ways = [
      ['phone', t('phone'), `<span dir="ltr">${e(M.phone)}</span>`, M.phoneHref, L('Call now', 'اتصل الآن'), false],
      ['map', t('address'), e(ar() ? M.address_ar : M.address_en), M.maps, t('directions'), true],
      ['globe', t('official_site'), 'cmj.jo', M.website, L('Visit website', 'زيارة الموقع'), true],
    ];
    return {
      html: `
      <div class="pg pg-contact cmj-contact">
        <section class="ct-hero">
          <div class="ct-hero-ph" data-par=".05">${pic('exhibits/secret-garden.jpg', '', true)}</div>
          <div class="wrap"><div class="ct-card" data-rv>
            <p class="mp-script" aria-hidden="true">${L('Say hello', 'قل مرحبًا')}</p>
            <h1 data-split>${L("Let's stay in touch", 'خلينا على تواصل')}</h1>
            <p class="pg-lead">${L('We would love to hear from you and help you plan your museum visit.', 'يسعدنا تواصلكم معنا واستقبال استفساراتكم حول زيارة المتحف.')}</p>
            <a class="btn primary lg" href="${M.phoneHref}">${ic('phone')}${L('Call us', 'اتصل بنا')}</a>
          </div></div>
        </section>
        <section class="ct-ways">
          <div class="wrap">
            <div class="pg-head" data-rv><span class="pg-kick">${L('Get in touch', 'تواصل معنا')}</span><h2>${L('Three ways to reach the museum', 'ثلاث طرق للوصول إلى المتحف')}</h2></div>
            ${ways.map(([i, h, v, href, label, ext], n) => `<a class="ct-way w${n}" href="${href}" ${ext ? 'target="_blank" rel="noopener"' : ''} data-rv>
              <span class="ct-ic">${ic(i)}</span><span class="ct-h">${e(h)}</span><span class="ct-v">${v}</span><span class="ct-go">${e(label)}${ic('arrow', 'flip')}</span></a>`).join('')}
          </div>
        </section>
        <section class="ct-social">
          <div class="wrap ct-social-in">
            <div data-rv><span class="pg-kick">${L('Follow along', 'تابعونا')}</span><h2>${L('Follow our adventures', 'تابع مغامراتنا')}</h2><p>${L('Stay connected with the museum on social media.', 'تابع المتحف على منصات التواصل الاجتماعي.')}</p></div>
            <div class="ct-socials">${Object.entries(M.social).map(([k, u]) => `<a href="${u}" target="_blank" rel="noopener" data-rv>${ic(k === 'x' ? 'xsoc' : k)}<span>${e({ facebook: 'Facebook', instagram: 'Instagram', x: 'X', youtube: 'YouTube', linkedin: 'LinkedIn' }[k] || k)}</span></a>`).join('')}</div>
          </div>
        </section>
        ${cta({ tone: 'coral', script: L('Questions?', 'أسئلة؟'), title: L('Have a question?', 'هل لديك استفسار؟'), text: L('Explore answers to frequently asked questions.', 'اطلع على إجابات الأسئلة الشائعة.'), btns: [['#faq', L('Explore FAQs', 'الأسئلة الشائعة'), 'primary']] })}
      </div>`
    };
  };
})();
