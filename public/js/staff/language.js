
(function () {
    'use strict';

    function setLanguage(language) {
        const selectedLanguage = language === 'ar' ? 'ar' : 'en';

        document.cookie =
            'visitor_language=' + selectedLanguage +
            '; path=/; max-age=31536000; SameSite=Lax';

        window.location.reload();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('visitor-language');

        if (!button) return;

        const currentLanguage =
            document.documentElement.lang === 'ar' ? 'ar' : 'en';

        button.textContent = currentLanguage === 'ar' ? 'EN' : 'AR';

        button.addEventListener('click', function () {
            setLanguage(currentLanguage === 'ar' ? 'en' : 'ar');
        });
    });
})();
