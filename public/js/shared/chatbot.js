(function () {

    const root = document.getElementById('cmj-chatbot');

    if (!root) return;

    const toggle = document.getElementById('cmj-chat-toggle');
    const panel = document.getElementById('cmj-chat-panel');
    const close = document.getElementById('cmj-chat-close');
    const form = document.getElementById('cmj-chat-form');
    const input = document.getElementById('cmj-chat-input');
    const send = document.getElementById('cmj-chat-send');
    const messages = document.getElementById('cmj-chat-messages');
    const suggestions = document.getElementById('cmj-chat-suggestions');

    let history = [];
    let busy = false;

    const translations = {

        en: {
            title: 'CMJ Q Assistant',
            subtitle: 'Your museum AI guide',
            welcome: 'Hello! Welcome to CMJ Q.\n\nI am your AI museum assistant. How can I help you today?',
            suggestions: 'Suggested questions',
            placeholder: 'Ask me anything...',
            loading: 'Thinking...',
            error: 'Something went wrong. Please try again.',
            rateLimit: 'Too many messages. Please try again in a minute.',
            open: 'Open chatbot',
            close: 'Close chatbot',
            send: 'Send message',
            tickets: 'What are the ticket prices?',
            hours: 'When is the museum open?',
            slots: 'What booking slots are available?',
            exhibitions: 'What exhibitions are available?'
        },

        ar: {
    title: 'مساعد CMJ Q',
    subtitle: 'دليلك الذكي في المتحف',
    welcome: 'أهلاً بك في CMJ Q!\n\nأنا مساعدك الذكي في المتحف. كيف يمكنني مساعدتك اليوم؟',
    suggestions: 'أسئلة مقترحة',
    placeholder: 'اسألني أي شيء...',
    loading: 'جاري التفكير...',
    error: 'حدث خطأ، يرجى المحاولة مرة أخرى.',
    rateLimit: 'تم إرسال رسائل كثيرة. يرجى المحاولة بعد دقيقة.',
    open: 'فتح المحادثة',
    close: 'إغلاق المحادثة',
    send: 'إرسال الرسالة',
    tickets: 'كم أسعار التذاكر؟',
    hours: 'ما هي أوقات دوام المتحف؟',
    slots: 'ما هي مواعيد الحجز المتاحة؟',
    exhibitions: 'ما هي المعارض الموجودة؟'
}

    };

    function getLanguage() {

        if (window.SQ && window.SQ.lang) {
            return window.SQ.lang === 'ar' ? 'ar' : 'en';
        }

        return document.documentElement.lang === 'ar'
            ? 'ar'
            : 'en';
    }

    function updateLanguage() {

        const language = getLanguage();
        const t = translations[language];

        root.dir = language === 'ar' ? 'rtl' : 'ltr';
        root.lang = language;

        root.querySelector('.cmj-chat-heading strong')
            .textContent = t.title;

        document.getElementById('cmj-chat-subtitle')
            .textContent = t.subtitle;

        document.getElementById('cmj-chat-welcome')
            .textContent = t.welcome;

        document.getElementById('cmj-chat-suggestions-title')
            .textContent = t.suggestions;

        input.placeholder = t.placeholder;
        input.setAttribute('aria-label', t.placeholder);
        toggle.setAttribute('aria-label', t.open);
        close.setAttribute('aria-label', t.close);
        send.setAttribute('aria-label', t.send);

        suggestions.querySelectorAll('[data-question]')
            .forEach(function (button) {

                button.textContent =
                    t[button.dataset.question];

            });
    }

    function openChat() {

        updateLanguage();

        panel.hidden = false;

        toggle.setAttribute('aria-expanded', 'true');

        input.focus();
    }

    function closeChat() {

        panel.hidden = true;

        toggle.setAttribute('aria-expanded', 'false');

        toggle.focus();
    }

    function scrollToBottom() {

        messages.scrollTop = messages.scrollHeight;
    }

    function addMessage(text, role) {

        const message = document.createElement('div');

        message.className = 'cmj-chat-message ' + role;

        message.dir = 'auto';

        message.textContent = text;

        messages.appendChild(message);

        scrollToBottom();

        return message;
    }

    async function sendMessage(text) {

        text = text.trim();

        if (!text || busy || text.length > 1000) return;

        busy = true;

        const language = getLanguage();
        const t = translations[language];

        const previousHistory = history.slice(-10);

        addMessage(text, 'user');

        input.value = '';

        suggestions.hidden = true;

        send.disabled = true;

        const loading = addMessage(t.loading, 'assistant');

        loading.classList.add('loading');

        const controller = new AbortController();

        const timeout = setTimeout(function () {
            controller.abort();
        }, 75000);

        try {

            const response = await fetch(root.dataset.url, {

                method: 'POST',

                credentials: 'same-origin',

                signal: controller.signal,

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': root.dataset.token
                },

                body: JSON.stringify({
                    message: text,
                    language: language,
                    history: previousHistory
                })

            });

            if (response.status === 429) {
                throw new Error(t.rateLimit);
            }

            if (!response.ok) {
                throw new Error(t.error);
            }

            const data = await response.json();

            if (!data.success || typeof data.answer !== 'string') {
                throw new Error(t.error);
            }

            loading.remove();

            addMessage(data.answer, 'assistant');

            history.push({
                role: 'user',
                content: text
            });

            history.push({
                role: 'assistant',
                content: data.answer.slice(0, 3000)
            });

            history = history.slice(-10);

        } catch (error) {

            loading.remove();

            addMessage(
                error.message === t.rateLimit
                    ? t.rateLimit
                    : t.error,
                'assistant'
            );

        } finally {

            clearTimeout(timeout);

            busy = false;

            send.disabled = false;

            scrollToBottom();

        }
    }

    toggle.addEventListener('click', function () {

        if (panel.hidden) {
            openChat();
        } else {
            closeChat();
        }

    });

    close.addEventListener('click', closeChat);

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        sendMessage(input.value);

    });

    suggestions.querySelectorAll('[data-question]')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const t = translations[getLanguage()];

                sendMessage(t[button.dataset.question]);

            });

        });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && !panel.hidden) {
            closeChat();
        }

    });

    window.addEventListener(
        'visitorLanguageChanged',
        updateLanguage
    );

    document.addEventListener(
        'visitorLanguageChanged',
        updateLanguage
    );

    new MutationObserver(updateLanguage).observe(
        document.documentElement,
        {
            attributes: true,
            attributeFilter: ['lang', 'dir']
        }
    );

    updateLanguage();

})();