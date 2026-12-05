document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // Language
    // =====================================

    const languageButton = document.getElementById('visitor-language');

    let language = localStorage.getItem('visitorLanguage') === 'ar'
        ? 'ar'
        : 'en';


    // Save Language Cookie

    function saveLanguageCookie() {

        document.cookie =
            'visitor_language=' + language +
            '; path=/' +
            '; max-age=31536000' +
            '; SameSite=Lax' +
            (window.location.protocol === 'https:' ? '; Secure' : '');

    }


    function applyLanguage() {

        saveLanguageCookie();


        // Page Language

        document.documentElement.lang = language;

        document.documentElement.dir =
            language === 'ar' ? 'rtl' : 'ltr';


        // Translate Text

        document.querySelectorAll('[data-en][data-ar]').forEach(function (element) {

            element.textContent = element.dataset[language];

        });


        // Translate Placeholders

        document.querySelectorAll(
            '[data-placeholder-en][data-placeholder-ar]'
        ).forEach(function (element) {

            element.placeholder = language === 'ar'
                ? element.dataset.placeholderAr
                : element.dataset.placeholderEn;

        });


        // Translate Titles

        document.querySelectorAll(
            '[data-title-en][data-title-ar]'
        ).forEach(function (element) {

            element.title = language === 'ar'
                ? element.dataset.titleAr
                : element.dataset.titleEn;

        });


        // Translate Accessibility Labels

        document.querySelectorAll(
            '[data-label-en][data-label-ar]'
        ).forEach(function (element) {

            element.setAttribute(
                'aria-label',
                language === 'ar'
                    ? element.dataset.labelAr
                    : element.dataset.labelEn
            );

        });


        // Translate Page Title

        const pageTitle = document.querySelector(
            'title[data-en][data-ar]'
        );

        if (pageTitle) {

            document.title = pageTitle.dataset[language];

        }


        // Language Button

        if (languageButton) {

            languageButton.textContent =
                language === 'ar' ? 'English' : 'العربية';

            languageButton.setAttribute(
                'aria-label',
                language === 'ar'
                    ? 'Switch to English'
                    : 'التبديل إلى العربية'
            );

        }


        // Notify Other JavaScript Files

        document.dispatchEvent(
            new CustomEvent('visitorLanguageChanged', {

                detail: {
                    language: language
                }

            })
        );

    }


    // Change Language

    if (languageButton) {

        languageButton.addEventListener('click', function () {

            language = language === 'en' ? 'ar' : 'en';

            localStorage.setItem('visitorLanguage', language);

            applyLanguage();

        });

    }


    // Shared Language Functions

    window.visitorLanguage = {

        get: function () {

            return language;

        },

        translate: function (english, arabic) {

            return language === 'ar' ? arabic : english;

        },

        refresh: function () {

            applyLanguage();

        }

    };


    applyLanguage();


    // =====================================
    // Confirmation Messages
    // =====================================

    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (!form.matches(
            '[data-confirm-en][data-confirm-ar]'
        )) {

            return;

        }

        const message = language === 'ar'
            ? form.dataset.confirmAr
            : form.dataset.confirmEn;

        if (!window.confirm(message)) {

            event.preventDefault();

        }

    });


    // =====================================
    // Dropdown Menus
    // =====================================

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


    // =====================================
    // Close Menus
    // =====================================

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


    // =====================================
    // Time Slot Selection
    // =====================================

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


    // =====================================
    // Navbar Scroll
    // =====================================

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