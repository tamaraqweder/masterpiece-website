(function () {

    function initPopup() {

        const popup = document.getElementById('cmj-promo-popup');

        if (!popup) return;

        const campaignId = popup.dataset.campaignId;
        const storageKey = 'cmj_campaign_seen_' + campaignId;

        try {
            if (sessionStorage.getItem(storageKey)) return;
        } catch (error) {}

        const closeButton = popup.querySelector('.promo-close');
        const bookButton = popup.querySelector('.promo-book');

        let previousFocus;

        function closePopup() {
            popup.hidden = true;

            if (previousFocus) {
                previousFocus.focus();
            }
        }

        closeButton.addEventListener('click', closePopup);

        bookButton.addEventListener('click', closePopup);

        popup.addEventListener('click', function (event) {
            if (event.target === popup) {
                closePopup();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (popup.hidden) return;

            if (event.key === 'Escape') {
                closePopup();
            }

            if (event.key === 'Tab') {
                if (event.shiftKey && document.activeElement === closeButton) {
                    event.preventDefault();
                    bookButton.focus();
                } else if (!event.shiftKey && document.activeElement === bookButton) {
                    event.preventDefault();
                    closeButton.focus();
                }
            }
        });

        setTimeout(function () {

            const hash = window.location.hash;

            if (hash && hash !== '#home' && hash !== '#/') {
                return;
            }

            previousFocus = document.activeElement;

            popup.hidden = false;
            closeButton.focus();

            try {
                sessionStorage.setItem(storageKey, 'true');
            } catch (error) {}

        }, 3000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPopup);
    } else {
        initPopup();
    }

})();