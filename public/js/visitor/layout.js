document.addEventListener('DOMContentLoaded', function () {

    // Language

    const languageButton = document.getElementById('visitor-language');

    let language = localStorage.getItem('visitorLanguage') === 'ar'
        ? 'ar'
        : 'en';

    function applyLanguage() {

        document.documentElement.lang = language;

        document.documentElement.dir =
            language === 'ar' ? 'rtl' : 'ltr';

        document.querySelectorAll('[data-en][data-ar]').forEach(function (element) {

            element.textContent = element.dataset[language];

        });

        if (languageButton) {

            languageButton.textContent =
                language === 'ar' ? 'English' : 'العربية';

        }
    }

    if (languageButton) {

        languageButton.addEventListener('click', function () {

            language = language === 'en' ? 'ar' : 'en';

            localStorage.setItem('visitorLanguage', language);

            applyLanguage();

        });
    }

    applyLanguage();


    // Dropdown Menus

    const menus = [
        ['bell-btn', 'bell-pop'],
        ['acct-btn', 'acct-pop'],
        ['visitor-menu', 'nav-links']
    ];

    function closeMenus() {

        menus.forEach(function ([buttonId, menuId]) {

            const button = document.getElementById(buttonId);

            const menu = document.getElementById(menuId);

            if (menu) {

                menu.classList.remove('open');

            }

            if (button) {

                button.setAttribute('aria-expanded', 'false');

            }

        });
    }

    menus.forEach(function ([buttonId, menuId]) {

        const button = document.getElementById(buttonId);

        const menu = document.getElementById(menuId);

        if (!button || !menu) return;

        button.addEventListener('click', function (event) {

            event.stopPropagation();

            const wasOpen = menu.classList.contains('open');

            closeMenus();

            if (!wasOpen) {

                menu.classList.add('open');

                button.setAttribute('aria-expanded', 'true');

            }

        });

    });


    // Close Menus

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.pop, .nav-links')) {

            closeMenus();

        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeMenus();

        }

    });

    document.querySelectorAll('#nav-links a').forEach(function (link) {

        link.addEventListener('click', closeMenus);

    });


    // Time Slot Selection

    const slotButtons = document.querySelectorAll('.day[data-slot]');

    const slotDetails = document.querySelectorAll('.sl-detail');

    slotButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            slotButtons.forEach(function (item) {

                item.setAttribute('aria-pressed', 'false');

            });

            slotDetails.forEach(function (detail) {

                detail.hidden = true;

            });

            button.setAttribute('aria-pressed', 'true');

            const selectedSlot = document.getElementById(
                'slot-' + button.dataset.slot
            );

            if (selectedSlot) {

                selectedSlot.hidden = false;

            }

        });

    });


    // Navbar Scroll

    const navbar = document.getElementById('visitor-nav');

    function updateNavbar() {

        if (navbar) {

            navbar.classList.toggle(
                'scrolled',
                window.scrollY > 8
            );

        }

    }

    window.addEventListener('scroll', updateNavbar, {
        passive: true
    });

    updateNavbar();

});