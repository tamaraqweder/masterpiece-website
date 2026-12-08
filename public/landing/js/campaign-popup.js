(function () {

    function initPopup() {

        const popup = document.getElementById('cmj-promo-popup');

        if (!popup) return;

        const storageKey =
            'cmj_campaign_closed_' + popup.dataset.campaignId;

        try {
            if (sessionStorage.getItem(storageKey)) return;
        } catch (error) {}

        const closeButton = popup.querySelector('.promo-close');
        const toggleButton = popup.querySelector('.promo-toggle');
        const bookButton = popup.querySelector('.promo-book');
        const details = popup.querySelector('.promo-content');
        const moreText = popup.querySelector('.promo-more');

        function togglePopup() {

            const expanded = popup.classList.toggle('expanded');

            details.hidden = !expanded;

            toggleButton.setAttribute(
                'aria-expanded',
                String(expanded)
            );

            moreText.textContent = expanded
                ? 'Show Less ↓'
                : 'Discover More ↑';
        }

        function closePopup() {

            popup.hidden = true;

            try {
                sessionStorage.setItem(storageKey, 'true');
            } catch (error) {}
        }

        toggleButton.addEventListener('click', togglePopup);

        closeButton.addEventListener('click', closePopup);

        bookButton.addEventListener('click', closePopup);

        document.addEventListener('keydown', function (event) {
            if (
                !popup.hidden &&
                event.key === 'Escape' &&
                popup.contains(document.activeElement)
            ) {
                closePopup();
            }
        });

        setTimeout(function () {

            const hash = window.location.hash;

            if (hash && hash !== '#home' && hash !== '#/') {
                return;
            }

            popup.hidden = false;

        }, 3000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPopup);
    } else {
        initPopup();
    }

})();