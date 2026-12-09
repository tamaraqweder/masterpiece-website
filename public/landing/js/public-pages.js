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

                <div class="program-photo">
    <img
        src="/landing/images/programs/${[
            'families.jpg',
            'outreach.jpg',
            'academy.jpg',
            'online.png',
            'birthdays.jpg',
            'mobile.jpg',
            'consultancy.jpg',
            'children-month.png'
        ][i]}"
        alt="${e(ar() ? p[1] : p[0])}"
        loading="lazy"
    >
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

  V.plan = () => {
    const M = SQ.config.museum;

    return {
      html: `
      <div class="cmj-plan">

        <section class="plan-hero">
          <div class="wrap">
            <div class="plan-hero-panel">

              <div class="plan-hero-copy">
                <span class="plan-kicker">CMJ ✳</span>

                <h1>${ar() ? 'خطط لزيارتك' : 'Plan Your Visit'}</h1>

                <p>${ar()
                  ? 'استعد ليوم مليء بالمرح والاكتشاف والتعلم في متحف الأطفال الأردني.'
                  : 'Get ready for a day full of fun, discovery and learning at the Children’s Museum Jordan.'}</p>

                <div class="plan-actions">
                  <a class="btn primary" href="#book">
                    ${e(t('nav_book'))}
                  </a>

                  <a class="btn ghost" href="${M.maps}"
                     target="_blank" rel="noopener">
                    ${U().icon('map')}
                    ${e(t('directions'))}
                  </a>
                </div>
              </div>

              <div class="plan-hero-image">
                ${U().media('exhibits', 'Museum', 'fill')}
              </div>

            </div>
          </div>
        </section>

        <section class="plan-section">
          <div class="wrap">

            <span class="plan-kicker">CMJ ✳</span>

            <h2>${e(t('hours_title'))}</h2>

            <div class="plan-hours-grid">

              ${M.hours.map((h, i) => `
                <article class="plan-hours-card plan-color-${i}">

                  <div class="plan-icon">
                    ${U().icon('clock')}
                  </div>

                  <h3>${e(t(h.k))}</h3>

                  ${h.range ? `
                    <p class="plan-range" dir="ltr">
                      ${e(h.range)}
                    </p>
                  ` : ''}

                  <dl class="plan-hours-list">
                    ${h.rows.map(r => `
                      <div class="plan-hours-row">
                        <dt>${e(t(r[0]))}</dt>
                        <dd dir="ltr">
                          ${r[1] === 'closed'
                            ? e(t('closed'))
                            : e(r[1])}
                        </dd>
                      </div>
                    `).join('')}
                  </dl>

                </article>
              `).join('')}

            </div>

            <div class="plan-note">
              ${U().icon('info')}

              <span>
                ${e(t('hours_note'))}
                <a href="${M.visitPage}"
                   target="_blank" rel="noopener">
                  cmj.jo
                </a>
              </span>
            </div>

          </div>
        </section>

        <section class="plan-section plan-guidelines">
          <div class="wrap">

            <span class="plan-kicker">CMJ ✳</span>

            <h2>${e(t('rules_title'))}</h2>

            <div class="plan-rules-grid">

              ${SQ.rules.map((r, i) => `
                <article class="plan-rule">

                  <div class="plan-rule-number">
                    ${String(i + 1).padStart(2, '0')}
                  </div>

                  <div class="plan-rule-content">
                    ${U().icon('shield')}
                    <p>${e(ar() ? r[1] : r[0])}</p>
                  </div>

                </article>
              `).join('')}

            </div>

          </div>
        </section>

        <section class="plan-section">
          <div class="wrap">

            <div class="plan-location">

              <div class="plan-location-copy">

                <span class="plan-kicker">CMJ ✳</span>

                <h2>${ar() ? 'كيف تصل إلينا؟' : 'Find Your Way'}</h2>

                <div class="plan-location-item">
                  <div class="plan-icon">
                    ${U().icon('map')}
                  </div>

                  <div>
                    <b>${e(t('address'))}</b>
                    <p>${e(ar() ? M.address_ar : M.address_en)}</p>
                  </div>
                </div>

                <div class="plan-location-item">
                  <div class="plan-icon">
                    ${U().icon('phone')}
                  </div>

                  <div>
                    <b>${e(t('phone'))}</b>
                    <p dir="ltr">
                      <a href="${M.phoneHref}">
                        ${e(M.phone)}
                      </a>
                    </p>
                  </div>
                </div>

                <a class="btn primary" href="${M.maps}"
                   target="_blank" rel="noopener">
                  ${e(t('directions'))}
                </a>

              </div>

              <div class="plan-location-art">
                <span>✳</span>
                <div class="plan-map-icon">
                  ${U().icon('map')}
                </div>
                <h3>${ar() ? 'عمّان، الأردن' : 'Amman, Jordan'}</h3>
              </div>

            </div>

          </div>
        </section>

        <section class="plan-section plan-last-section">
          <div class="wrap">

            <div class="plan-cta">

              <div>
                <span class="plan-kicker">CMJ ✳</span>

                <h2>${ar()
                  ? 'جاهزون للمغامرة؟'
                  : 'Ready for an Adventure?'}</h2>

                <p>${ar()
                  ? 'ابدأ رحلتك في عالم من الاكتشاف والمرح.'
                  : 'Start your journey into a world of discovery and fun.'}</p>
              </div>

              <a class="btn primary" href="#book">
                ${e(t('nav_book'))}
              </a>

            </div>

          </div>
        </section>

      </div>`
    };
  };
  V.tickets = () => {
    const tickets = SQ.ticketTypes || [];
    const bookingUrl = '/visitor/booking';

    return {
      html: `
      <div class="cmj-tickets">

        <section class="tickets-hero">
          <div class="wrap">
            <div class="tickets-hero-panel">

              <div class="tickets-hero-copy">
                <span class="tickets-kicker">CMJ ✳</span>

                <h1>${ar()
                  ? 'تذكرتك إلى عالم المرح'
                  : 'Your Ticket to Adventure'}</h1>

                <p>${ar()
                  ? 'استمتع بتجربة مليئة بالاكتشاف والتعلم والمرح.'
                  : 'Discover a world of learning, creativity and fun.'}</p>

                <a class="btn primary" href="${bookingUrl}">
                  ${e(t('nav_book'))}
                </a>
              </div>

              <div class="tickets-hero-art">
                <div class="tickets-decoration">✳</div>

                <div class="tickets-sample">
                  <span>CMJ Q</span>
                  <h2>${ar() ? 'تذكرة دخول' : 'ADMIT ONE'}</h2>
                  <p>Children's Museum Jordan</p>
                  <div class="tickets-barcode" aria-hidden="true"></div>
                </div>
              </div>

            </div>
          </div>
        </section>

        <section class="tickets-section">
          <div class="wrap">

            <span class="tickets-kicker">CMJ ✳</span>

            <h2>${ar() ? 'تذاكر الدخول' : 'Admission Tickets'}</h2>

            <p class="tickets-section-lead">
              ${ar()
                ? 'اختر التذاكر المناسبة لزيارتك القادمة.'
                : 'Explore the available tickets for your next visit.'}
            </p>

            <div class="tickets-grid">

              ${tickets.length ? tickets.map((ticket, i) => {

                const free = Number(ticket.price) === 0;

                return `
                  <article class="ticket-card ticket-color-${i % 4}">

                    <div class="ticket-card-top">

                      <div class="ticket-icon">
                        ${U().icon(free ? 'star' : 'users')}
                      </div>

                      ${free ? `
                        <span class="ticket-free-label">
                          ${ar() ? 'مجاني' : 'FREE'}
                        </span>
                      ` : ''}

                    </div>

                    <h3>${e(ticket.name)}</h3>

                    <p class="ticket-description">
                      ${e(ticket.description || '')}
                    </p>

                    <div class="ticket-divider"></div>

                    <div class="ticket-price">
                      ${free ? `
                        <strong>${ar() ? 'مجاني' : 'Free'}</strong>
                      ` : `
                        <strong dir="ltr">
                          ${Number(ticket.price).toFixed(3).replace(/\.?0+$/, '')}
                        </strong>
                        <span>${ar() ? 'د.أ' : 'JOD'}</span>
                      `}
                    </div>

                    <a class="ticket-book-btn" href="${bookingUrl}">
                      ${ar() ? 'احجز زيارتك' : 'Book Your Visit'}
                      <span>${ar() ? '←' : '→'}</span>
                    </a>

                  </article>
                `;

              }).join('') : U().empty(
                ar()
                  ? 'لا توجد تذاكر متاحة حالياً'
                  : 'No tickets available at the moment'
              )}

            </div>
          </div>
        </section>

        <section class="tickets-section tickets-bottom">
          <div class="wrap">
            <div class="tickets-cta">

              <div>
                <span class="tickets-kicker">CMJ ✳</span>

                <h2>${ar()
                  ? 'خطط ليومك معنا'
                  : 'Make the Most of Your Visit'}</h2>

                <p>${ar()
                  ? 'تعرف على أوقات الدوام وتعليمات الزيارة.'
                  : 'Explore opening hours and visitor guidelines.'}</p>
              </div>

              <a class="btn primary" href="#plan">
                ${ar() ? 'خطط لزيارتك' : 'Plan Your Visit'}
              </a>

            </div>
          </div>
        </section>

      </div>`
    };
  };
  V.faq = () => ({
    html: `
      <div class="cmj-faq">

        <section class="faq-hero">
          <div class="wrap">
            <div class="faq-hero-panel">

              <div class="faq-hero-copy">
                <span class="faq-kicker">CMJ Q</span>

                <h1>${ar()
                  ? 'كيف يمكننا مساعدتك؟'
                  : 'How Can We Help You?'}</h1>

                <p>${ar()
                  ? 'إجابات على الأسئلة الأكثر شيوعاً حول زيارتك للمتحف.'
                  : 'Find answers to frequently asked questions about your museum visit.'}</p>

                <div class="faq-search-box">
                  ${U().icon('search')}

                  <input
                    id="faq-search"
                    type="search"
                    aria-label="${ar() ? 'البحث عن سؤال' : 'Search questions'}"
                    placeholder="${ar()
                      ? 'ابحث عن سؤال...'
                      : 'Search for a question...'}"
                  >
                </div>
              </div>

              <div class="faq-hero-art" aria-hidden="true">
                <div class="faq-bubble faq-bubble-one">?</div>
                <div class="faq-bubble faq-bubble-two">!</div>
                <div class="faq-bubble faq-bubble-three">?</div>
              </div>

            </div>
          </div>
        </section>

        <section class="faq-section">
          <div class="wrap">

            <span class="faq-kicker">CMJ Q</span>

            <h2>${ar()
              ? 'الأسئلة الشائعة'
              : 'Frequently Asked Questions'}</h2>

            <div class="faq-list">

              ${SQ.faq.map((f, i) => `
                <details class="faq-item" ${i === 0 ? 'open' : ''}>

                  <summary>

                    <span class="faq-number">
                      ${String(i + 1).padStart(2, '0')}
                    </span>

                    <h3>${e(ar() ? f[1] : f[0])}</h3>

                    <span class="faq-toggle">
                      ${U().icon('plus')}
                    </span>

                  </summary>

                  <div class="faq-answer">
                    <p>${e(ar() ? f[3] : f[2])}</p>
                  </div>

                </details>
              `).join('')}

              <div id="faq-no-results" class="faq-no-results" hidden>
                ${ar()
                  ? 'لم يتم العثور على نتائج.'
                  : 'No matching questions found.'}
              </div>

            </div>
          </div>
        </section>

        <section class="faq-section faq-bottom">
          <div class="wrap">

            <div class="faq-cta">

              <div>
                <span class="faq-kicker">CMJ Q</span>

                <h2>${ar()
                  ? 'هل لديك سؤال آخر؟'
                  : 'Still Have a Question?'}</h2>

                <p>${ar()
                  ? 'يسعدنا مساعدتك والإجابة عن استفساراتك.'
                  : 'We are happy to help with your questions.'}</p>
              </div>

              <a class="btn primary" href="#contact">
                ${ar() ? 'تواصل معنا' : 'Contact Us'}
              </a>

            </div>

          </div>
        </section>

      </div>
    `,

    mount() {

      const search = document.getElementById('faq-search');

      const items = document.querySelectorAll(
        '.cmj-faq .faq-item'
      );

      const noResults = document.getElementById(
        'faq-no-results'
      );

      search.addEventListener('input', () => {

        const query = search.value.trim().toLowerCase();

        let visible = 0;

        items.forEach(item => {

          const match = item.textContent
            .toLowerCase()
            .includes(query);

          item.hidden = !match;

          if (match) {
            visible++;
          }

        });

        noResults.hidden = visible !== 0;

      });

      items.forEach(item => {

        item.addEventListener('toggle', () => {

          if (item.open) {

            items.forEach(other => {

              if (other !== item) {
                other.open = false;
              }

            });

          }

        });

      });

    }

  });
  V.contact = () => {
    const M = SQ.config.museum;

    return {
      html: `
      <div class="cmj-contact">

        <section class="contact-hero">
          <div class="wrap">
            <div class="contact-hero-panel">

              <div class="contact-hero-copy">

                <span class="contact-kicker">CMJ Q</span>

                <h1>${ar()
                  ? 'خلينا على تواصل'
                  : "Let's Stay in Touch"}</h1>

                <p>${ar()
                  ? 'يسعدنا تواصلكم معنا واستقبال استفساراتكم حول زيارة المتحف.'
                  : 'We would love to hear from you and help you plan your museum visit.'}</p>

                <a class="btn primary" href="${M.phoneHref}">
                  ${U().icon('phone')}
                  ${ar() ? 'اتصل بنا' : 'Call Us'}
                </a>

              </div>

              <div class="contact-hero-image">
                ${U().media('exhibits', 'Museum', 'fill')}
              </div>

            </div>
          </div>
        </section>

        <section class="contact-section">
          <div class="wrap">

            <span class="contact-kicker">CMJ Q</span>

            <h2>${ar() ? 'تواصل معنا' : 'Get in Touch'}</h2>

            <div class="contact-grid">

              <article class="contact-card contact-blue">

                <div class="contact-icon">
                  ${U().icon('phone')}
                </div>

                <h3>${e(t('phone'))}</h3>

                <p dir="ltr">
                  <a href="${M.phoneHref}">
                    ${e(M.phone)}
                  </a>
                </p>

                <a class="contact-link" href="${M.phoneHref}">
                  ${ar() ? 'اتصل الآن' : 'Call Now'}
                </a>

              </article>

              <article class="contact-card contact-yellow">

                <div class="contact-icon">
                  ${U().icon('map')}
                </div>

                <h3>${e(t('address'))}</h3>

                <p>${e(ar() ? M.address_ar : M.address_en)}</p>

                <a class="contact-link"
                   href="${M.maps}"
                   target="_blank"
                   rel="noopener">
                  ${e(t('directions'))}
                </a>

              </article>

              <article class="contact-card contact-green">

                <div class="contact-icon">
                  ${U().icon('info')}
                </div>

                <h3>${e(t('official_site'))}</h3>

                <p>cmj.jo</p>

                <a class="contact-link"
                   href="${M.website}"
                   target="_blank"
                   rel="noopener">
                  ${ar() ? 'زيارة الموقع' : 'Visit Website'}
                </a>

              </article>

            </div>

          </div>
        </section>

        <section class="contact-section contact-social-section">
          <div class="wrap">

            <div class="contact-social-panel">

              <div>

                <span class="contact-kicker">CMJ Q</span>

                <h2>${ar()
                  ? 'تابع مغامراتنا'
                  : 'Follow Our Adventures'}</h2>

                <p>${ar()
                  ? 'تابع المتحف على منصات التواصل الاجتماعي.'
                  : 'Stay connected with the museum on social media.'}</p>

              </div>

              <div class="contact-socials">

                ${Object.entries(M.social).map(([k, u]) => `
                  <a href="${u}"
                     target="_blank"
                     rel="noopener"
                     aria-label="${e(k)}"
                     title="${e(k)}">

                    ${U().icon(k === 'x' ? 'xsoc' : k)}

                  </a>
                `).join('')}

              </div>

            </div>

          </div>
        </section>

        <section class="contact-section contact-bottom">
          <div class="wrap">

            <div class="contact-cta">

              <div>

                <h2>${ar()
                  ? 'هل لديك استفسار؟'
                  : 'Have a Question?'}</h2>

                <p>${ar()
                  ? 'اطلع على إجابات الأسئلة الشائعة.'
                  : 'Explore answers to frequently asked questions.'}</p>

              </div>

              <a class="btn primary" href="#faq">
                ${ar() ? 'الأسئلة الشائعة' : 'Explore FAQs'}
              </a>

            </div>

          </div>
        </section>

      </div>`
    };
  };
})();
