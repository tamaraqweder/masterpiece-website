let language = localStorage.getItem('sq_lang') === 'ar'
        ? 'ar' : 'en';

    function applyLanguage() {

        document.documentElement.lang = language;
        document.documentElement.dir = language === 'ar' ? 'rtl' : 'ltr';

        document.querySelectorAll('[data-en][data-ar]').forEach(element => {
            element.textContent = element.dataset[language];
        });

        document.querySelectorAll('[data-placeholder-en]').forEach(element => {
            element.placeholder = language === 'ar'
                ? element.dataset.placeholderAr
                : element.dataset.placeholderEn;
        });

        document.getElementById('languageButton').textContent =
            language === 'en' ? 'العربية' : 'English';

        localStorage.setItem('sq_lang', language);
    }

    document.getElementById('languageButton').addEventListener('click', () => {
        language = language === 'en' ? 'ar' : 'en';
        applyLanguage();
    });

    applyLanguage();