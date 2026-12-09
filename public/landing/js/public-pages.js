/* =========================================================================
   Public pages + authentication
   Laravel: resources/views/{about,exhibitions,plan,tickets,faq,contact}.blade.php
            resources/views/auth/{login,register,staff-register,pending}.blade.php
   ========================================================================= */
(function () {
  const t = (k, v) => SQ.t(k, v), U = () => SQ.ui;
  const e = v => SQ.ui.esc(v);
  const ar = () => SQ.lang === 'ar';
  const head = (title, lead, kicker) => `<section class="page-head"><div class="wrap">${kicker ? `<span class="kicker">${e(kicker)}</span>` : ''}<h1>${e(title)}</h1>${lead ? `<p class="lead">${e(lead)}</p>` : ''}</div></section>`;
  const V = SQ.views = SQ.views || {};

  V.about = () => ({
    html: `
    <div class="cmj-about">

      <section class="about-hero">
        <div class="wrap about-hero-grid">

          <div class="about-intro">
            <span class="about-kicker">
              <span class="about-spark">✳</span>
              ${e(t('brand_sub'))}
            </span>

            <h1>${ar()
              ? 'عقول صغيرة.<br><em>اكتشافات كبيرة.</em>'
              : 'Little minds.<br><em>Big discoveries.</em>'}
            </h1>

            <p>${e(t('about_lead'))}</p>

            <a class="btn primary lg" href="#exhibitions">
              ${e(t('nav_exhibitions'))}
              ${U().icon('star')}
            </a>
          </div>

          <div class="about-hero-art">
            <span class="about-shape shape-one"></span>
            <span class="about-shape shape-two"></span>

            <div class="about-main-photo">
              ${U().media('exhibits', SQ.config.museum.name_en, '', {})}
            </div>

            <div class="about-photo-label">
              ${U().icon('star')}
              <span>${ar() ? 'نتعلم من خلال اللعب' : 'Learning through play'}</span>
            </div>

            <span class="about-decoration">✳</span>
          </div>

        </div>
      </section>

      <section class="about-numbers">
        <div class="wrap about-number-grid">

          <article class="about-number sky">
            ${U().icon('star')}
            <strong>${SQ.exhibitions.length}</strong>
            <span>${e(t('nav_exhibitions'))}</span>
          </article>

          <article class="about-number sun">
            ${U().icon('calendar')}
            <strong>2007</strong>
            <span>${ar() ? 'سنة الافتتاح' : 'Year opened'}</span>
          </article>

          <article class="about-number mint">
            ${U().icon('map')}
            <strong>${ar() ? 'عمّان' : 'Amman'}</strong>
            <span>${ar() ? 'الأردن' : 'Jordan'}</span>
          </article>

        </div>
      </section>

      <section class="about-story">
        <div class="wrap about-story-grid">

          <div class="about-story-photo">
            ${U().media('outdoor', ar() ? 'منطقة اللعب الخارجية' : 'Outdoor Play Area', '', {})}
          </div>

          <div class="about-story-text">
            <span class="about-kicker">
              ${ar() ? 'قصتنا' : 'Our story'}
            </span>

            <h2>${e(t('about_title'))}</h2>

            <p>${e(t('about_p2'))}</p>

            <a class="btn ghost" href="${SQ.config.museum.website}"
               target="_blank" rel="noopener">
              ${U().icon('globe')}
              ${e(t('official_site'))}
            </a>
          </div>

        </div>
      </section>

      <section class="about-programs">
        <div class="wrap">

          <div class="about-section-title">
            <span class="about-kicker">✳ CMJ</span>
            <h2>${e(t('programs'))}</h2>
          </div>

          <div class="about-program-grid">

            ${SQ.programs.map((p, i) => `
              <article class="about-program-card">
                <span class="program-number">
                  ${String(i + 1).padStart(2, '0')}
                </span>

                <div class="program-icon">
                  ${U().icon(['heart','globe','book','cpu','star','map','shapes','sun'][i % 8])}
                </div>

                <h3>${e(ar() ? p[1] : p[0])}</h3>
              </article>
            `).join('')}

          </div>
        </div>
      </section>

      <section class="about-mobile">
        <div class="wrap about-mobile-grid">

          <div class="about-mobile-text">
            <span class="about-kicker">CMJ ✳</span>

            <h2>${ar()
              ? 'متحف الأطفال المتنقل'
              : 'Mobile Children’s Museum'}
            </h2>

            <a class="btn primary" href="#plan">
              ${e(t('plan_title'))}
            </a>
          </div>

          <div class="about-mobile-photo">
            ${U().media('mobile', ar() ? 'متحف الأطفال المتنقل' : 'Mobile Children’s Museum', '', {})}
          </div>

        </div>
      </section>

    </div>`
  });
  V.exhibitions = () => {
    const cats = Object.keys(SQ.galleryCats);

    return {
      html: `
      <div class="cmj-exhibitions">

        <section class="ex-hero">
          <div class="wrap">
            <div class="ex-hero-panel">

              <div class="ex-hero-copy">
                <span class="ex-kicker">
                  ${ar() ? 'عالم من الاكتشاف' : 'A WORLD OF DISCOVERY'} ✳
                </span>

                <h1>${ar()
                  ? 'ماذا ستكتشف<br>اليوم؟'
                  : 'What will you<br>discover today?'}
                </h1>

                <p>${e(t('exhibitions_lead'))}</p>

                <div class="ex-count">
                  <strong>${SQ.exhibitions.length}</strong>
                  <span>${e(t('nav_exhibitions'))}</span>
                </div>

                <a class="btn ex-explore-btn" href="#exhibitions"
                   id="ex-explore">
                  ${ar() ? 'ابدأ الاستكشاف' : 'Start exploring'}
                </a>
              </div>

              <div class="ex-hero-photo">
                ${U().media('exhibits', SQ.config.museum.name_en, '', {})}
              </div>

              <span class="ex-hero-star" aria-hidden="true">✳</span>

            </div>
          </div>
        </section>

        <section class="ex-discovery" id="ex-discovery">
          <div class="wrap">

            <div class="ex-section-heading">
              <span class="ex-kicker">CMJ ✳</span>
              <h2>${e(t('exhibitions_title'))}</h2>
            </div>

            <div class="ex-search-box">
              <div class="ex-search">
                ${U().icon('search')}
                <input type="search" id="ex-q"
                  placeholder="${e(t('search_galleries'))}"
                  aria-label="${e(t('search_galleries'))}">
              </div>

              <div class="ex-filters" id="ex-cats">
                <button class="chip on" data-cat=""
                  aria-pressed="true">
                  ${e(t('all'))}
                </button>

                ${cats.map(c => `
                  <button class="chip" data-cat="${e(c)}"
                    aria-pressed="false">
                    ${e(SQ.galleryCats[c][ar() ? 1 : 0])}
                  </button>
                `).join('')}
              </div>
            </div>

            <div class="ex-results" id="ex-results"
                 aria-live="polite"></div>

            <div class="ex-gallery" id="ex-grid"></div>

          </div>
        </section>

        <section class="ex-facilities">
          <div class="wrap">

            <span class="ex-kicker">CMJ ✳</span>
            <h2>${e(t('facilities'))}</h2>

            <div class="ex-facilities-grid">

              <article class="ex-facility">
                <span class="ex-facility-icon">
                  ${U().icon('heart')}
                </span>
                <h3>${ar() ? 'المطعم' : 'The Restaurant'}</h3>
              </article>

              <article class="ex-facility">
                <span class="ex-facility-icon">
                  ${U().icon('cart')}
                </span>
                <h3>${ar() ? 'دكّان المتحف' : 'The Museum’s Shop'}</h3>
              </article>

              <article class="ex-facility ex-outdoor">
                ${U().media('outdoor', ar()
                  ? 'منطقة اللعب الخارجية'
                  : 'Outdoor Play Area', '', {})}
                <h3>${ar()
                  ? 'منطقة اللعب الخارجية'
                  : 'Outdoor Play Area'}</h3>
              </article>

            </div>
          </div>
        </section>

      </div>`,

      mount() {
        let cat = '';

        const draw = () => {
          const q = document.getElementById('ex-q')
            .value.trim().toLowerCase();

          const list = SQ.exhibitions.filter(g =>
            (!cat || g.cat === cat) &&
            (!q ||
              g.name.toLowerCase().includes(q) ||
              g.name_ar.includes(q))
          );

          document.getElementById('ex-results').textContent =
            ar()
              ? `${list.length} من المعروضات`
              : `${list.length} exhibitions`;

          document.getElementById('ex-grid').innerHTML =
            list.length ? list.map(g => {

              SQ.config.media['ex-' + g.slug] =
                SQ.config.media['ex-' + g.slug] || {
                  local: `/landing/images/exhibits/${g.slug}.jpg`,
                  label: g.name,
                  label_ar: g.name_ar,
                  tone: ['sky', 'sun', 'mint', 'coral'][g.slug.length % 4],
                  source: 'Add official gallery photo'
                };

              return `
                <button class="ex-card ex-gallery-card"
                  data-ex="${e(g.slug)}"
                  style="--h:${g.hue}">

                  <span class="gal-art">
                    ${U().media('ex-' + g.slug, g.name,
                      'fill', { icon: g.icon })}

                    <span class="gal-ic">
                      ${U().icon(g.icon)}
                    </span>

                    <span class="ex-category">
                      ${e(SQ.galleryCats[g.cat][ar() ? 1 : 0])}
                    </span>
                  </span>

                  <span class="ex-gallery-info">
                    <span>
                      <b>${e(ar() ? g.name_ar : g.name)}</b>
                      <small>${e(ar() ? g.name : g.name_ar)}</small>
                    </span>

                    <span class="ex-arrow" aria-hidden="true">
                      ${ar() ? '↖' : '↗'}
                    </span>
                  </span>

                </button>`;

            }).join('') : U().empty(t('no_results'));
        };

        document.getElementById('ex-q').oninput = draw;

        document.getElementById('ex-cats').onclick = ev => {
          const b = ev.target.closest('[data-cat]');

          if (!b) return;

          cat = b.dataset.cat;

          document.querySelectorAll('#ex-cats .chip')
            .forEach(c => {
              c.classList.toggle('on', c === b);
              c.setAttribute('aria-pressed', String(c === b));
            });

          draw();
        };

        document.getElementById('ex-grid').onclick = ev => {
          const b = ev.target.closest('[data-ex]');

          if (b) SQ.showExhibit(b.dataset.ex);
        };

        document.getElementById('ex-explore').onclick = ev => {
          ev.preventDefault();

          document.getElementById('ex-discovery')
            .scrollIntoView({ block: 'start' });
        };

        draw();
      }
    };
  };
  const hoursTable = () => SQ.config.museum.hours.map(h => `<div class="card hours"><h3>${U().icon('clock')}${e(t(h.k))}</h3>${h.range ? `<p class="muted" dir="ltr" style="text-align:start">${e(h.range)}</p>` : ''}<dl class="kv">${h.rows.map(r => `<dt>${e(t(r[0]))}</dt><dd class="nowrap" dir="ltr" style="text-align:start">${r[1] === 'closed' ? e(t('closed')) : e(r[1])}</dd>`).join('')}</dl></div>`).join('');

  V.plan = () => ({
    html: `${head(t('plan_title'), t('hours_note'))}
    <section class="band"><div class="wrap"><h2>${e(t('hours_title'))}</h2><div class="grid g4">${hoursTable()}</div>
      <p class="muted" style="margin-top:12px">${U().icon('info')} ${e(t('hours_note'))} · <a href="${SQ.config.museum.visitPage}" target="_blank" rel="noopener">cmj.jo/visit-us</a></p>
      <div class="grid g2" style="margin-top:36px"><div class="card"><h3>${U().icon('shield')}${e(t('rules_title'))}</h3><ul class="rules">${SQ.rules.map(r => `<li>${e(ar() ? r[1] : r[0])}</li>`).join('')}</ul></div>
      <div class="card"><h3>${U().icon('map')}${e(t('address'))}</h3><p>${e(ar() ? SQ.config.museum.address_ar : SQ.config.museum.address_en)}</p><p dir="ltr" style="text-align:start">${U().icon('phone')} ${e(SQ.config.museum.phone)}</p>
        <div class="row"><a class="btn primary" href="${SQ.config.museum.maps}" target="_blank" rel="noopener">${U().icon('map')}${e(t('directions'))}</a><a class="btn ghost" href="#book">${e(t('nav_book'))}</a></div></div></div></div></section>`,
  });

  V.tickets = () => {
    const rows = [['t_members', null], ['t_resident', 3.5], ['t_nonresident', 5], ['t_infant', null], ['t_groups', 3], ['t_schools', 3]];
    return {
      html: `${head(t('tickets_title'), t('tickets_lead'))}
      <section class="band"><div class="wrap"><div class="card"><div class="table-wrap"><table class="stack"><thead><tr><th>${e(t('nav_tickets'))}</th><th class="num">${e(t('amount'))}</th></tr></thead><tbody>
        ${rows.map(r => `<tr><td data-l="${e(t('nav_tickets'))}">${e(t(r[0]))}</td><td class="num" data-l="${e(t('amount'))}"><b>${r[1] == null ? e(t('t_free')) : U().money(r[1])}</b> ${r[1] == null ? '' : `<small class="muted">${e(t('t_per'))}</small>`}</td></tr>`).join('')}
      </tbody></table></div><p class="muted" style="margin-top:14px">${U().icon('info')} ${e(t('t_groups_note'))}</p></div>
      <div class="notice warn" style="margin-top:20px">${U().icon('info')}<span>${e(t('s9_project'))} <a href="${SQ.config.museum.ticketsPortal}" target="_blank" rel="noopener">cmjportal.com</a></span></div></div></section>`,
    };
  };

  V.faq = () => ({
    html: `${head(t('faq_title'))}<section class="band"><div class="wrap faq">${SQ.faq.map((f, i) => `<details class="card" ${i === 0 ? 'open' : ''}><summary><b>${e(ar() ? f[1] : f[0])}</b>${U().icon('plus')}</summary><p>${e(ar() ? f[3] : f[2])}</p></details>`).join('')}</div></section>`,
  });

  V.contact = () => {
    const M = SQ.config.museum;
    return {
      html: `${head(t('contact_title'), t('contact_lead'))}
      <section class="band"><div class="wrap grid g2">
        <div class="card"><dl class="kv"><dt>${e(t('phone'))}</dt><dd dir="ltr" style="text-align:start"><a href="${M.phoneHref}">${e(M.phone)}</a></dd><dt>${e(t('address'))}</dt><dd>${e(ar() ? M.address_ar : M.address_en)}</dd><dt>${e(t('official_site'))}</dt><dd><a href="${M.website}" target="_blank" rel="noopener">cmj.jo</a></dd></dl>
          <div class="row" style="margin-top:20px"><a class="btn primary" href="${M.maps}" target="_blank" rel="noopener">${U().icon('map')}${e(t('directions'))}</a></div>
          <h3 style="margin-top:24px">${e(t('follow'))}</h3><div class="socials dark">${Object.entries(M.social).map(([k, u]) => `<a href="${u}" target="_blank" rel="noopener" aria-label="${k}">${U().icon(k === 'x' ? 'xsoc' : k)}</a>`).join('')}</div></div>
        <form class="card form" id="contact-form" novalidate><h3>${e(t('contact_form'))}</h3>
          <label>${e(t('your_name'))}<input name="name" required autocomplete="name"></label><label>${e(t('email'))}<input name="email" type="email" required autocomplete="email"></label>
          <label>${e(t('message'))}<textarea name="message" rows="4" required></textarea></label><button class="btn primary">${e(t('send'))}</button>${U().demoTag()}</form>
      </div></section>`,
      mount() { const f = document.getElementById('contact-form'); f.onsubmit = ev => { ev.preventDefault(); U().toast(SQ.lang === 'ar' ? 'إرسال الرسائل غير متاح بعد' : 'Message sending is not available yet'); }; },
    };
  };

})();
