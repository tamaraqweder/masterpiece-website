(function () {
    const language = localStorage.getItem('sq_lang') === 'ar' ? 'ar' : 'en';

    document.documentElement.lang = language;
    document.documentElement.dir = language === 'ar' ? 'rtl' : 'ltr';
})();
