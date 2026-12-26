/* Masterpiece campaign strip: a compact "what's on" bar that appears once the
   3D tour is over (or after a few seconds on other home layouts), and opens
   the campaign poster in a sheet. Closing it is remembered for the session. */
(function () {

    function initPopup() {

        const popup = document.getElementById('cmj-promo-popup');
        if (!popup) return;

        const storageKey = 'cmj_campaign_closed_' + popup.dataset.campaignId;
        try { if (sessionStorage.getItem(storageKey)) return; } catch (error) {}

        const toggle = popup.querySelector('.promo-toggle');
        const closeBtn = popup.querySelector('.promo-close');
        const sheet = popup.querySelector('.promo-sheet');
        const sheetX = popup.querySelector('.promo-sheet-x');
        const book = popup.querySelector('.promo-book');
        let lastFocus = null, shown = false;
        // the sheet must not live inside the sliding (transformed) strip, or it cannot cover the screen
        document.body.appendChild(sheet);

        const lang = () => (window.SQ && SQ.lang) || document.documentElement.lang || 'en';
        function applyLang() {
            const ar = lang() === 'ar';
            [popup, sheet].forEach(root => root.querySelectorAll('[data-en][data-ar]').forEach(el => { el.textContent = ar ? el.dataset.ar : el.dataset.en; }));
            popup.setAttribute('dir', ar ? 'rtl' : 'ltr'); sheet.setAttribute('dir', ar ? 'rtl' : 'ltr');
        }

        function openSheet() {
            lastFocus = document.activeElement;
            sheet.hidden = false;
            requestAnimationFrame(() => sheet.classList.add('in'));
            toggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('modal-open');
            sheetX.focus();
        }
        function closeSheet() {
            sheet.classList.remove('in');
            toggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('modal-open');
            setTimeout(() => { sheet.hidden = true; }, 250);
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }
        function closePopup() {
            if (!sheet.hidden) closeSheet();
            popup.classList.remove('show');
            setTimeout(() => { popup.hidden = true; }, 300);
            try { sessionStorage.setItem(storageKey, 'true'); } catch (error) {}
        }
        function show() {
            if (shown) return;
            const hash = window.location.hash;
            if (hash && hash !== '#home' && hash !== '#/') return;
            shown = true;
            applyLang();
            popup.hidden = false;
            requestAnimationFrame(() => popup.classList.add('show'));
        }

        toggle.addEventListener('click', openSheet);
        closeBtn.addEventListener('click', closePopup);
        sheetX.addEventListener('click', closeSheet);
        book.addEventListener('click', closePopup);
        sheet.addEventListener('click', e => { if (e.target === sheet) closeSheet(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && !sheet.hidden) closeSheet(); });
        document.addEventListener('click', e => { if (e.target.closest && e.target.closest('[data-lang]')) setTimeout(applyLang, 50); });

        // Wait for the end of the 3D tour; fall back to a short delay.
        function watch() {
            const target = document.getElementById('mp-visit');
            if (target && 'IntersectionObserver' in window) {
                const io = new IntersectionObserver(list => { if (list.some(en => en.isIntersecting)) { show(); io.disconnect(); } }, { threshold: .05 });
                io.observe(target);
            } else {
                setTimeout(show, 3000);
            }
        }
        setTimeout(watch, 600);
        window.addEventListener('hashchange', () => { if (!shown) setTimeout(watch, 600); });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initPopup);
    else initPopup();

})();
