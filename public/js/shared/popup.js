(function () {

    let dialog;
    let queue = Promise.resolve();

    const approvedForms = new WeakSet();
    const pendingForms = new WeakSet();

    function isArabic() {
        return document.documentElement.lang === 'ar';
    }

    function translate(en, ar) {
        return isArabic() ? ar : en;
    }

    function createPopup() {

        if (dialog) return;

        dialog = document.createElement('dialog');

        dialog.id = 'cmj-global-popup';

        dialog.setAttribute(
            'aria-labelledby',
            'cmj-popup-title'
        );

        dialog.setAttribute(
            'aria-describedby',
            'cmj-popup-message'
        );

        dialog.innerHTML = `
            <div class="cmj-popup-icon" aria-hidden="true"></div>

            <h2 class="cmj-popup-title"
                id="cmj-popup-title"></h2>

            <p class="cmj-popup-message"
               id="cmj-popup-message"
               dir="auto"></p>

            <div class="cmj-popup-actions">

                <button type="button"
                        class="cmj-popup-cancel">
                </button>

                <button type="button"
                        class="cmj-popup-confirm">
                </button>

            </div>
        `;

        document.body.appendChild(dialog);
    }

    function showPopup(message, type, confirmation) {

        function open() {

            return new Promise(function (resolve) {

                createPopup();

                const icon = dialog.querySelector('.cmj-popup-icon');
                const title = dialog.querySelector('.cmj-popup-title');
                const text = dialog.querySelector('.cmj-popup-message');

                const cancel = dialog.querySelector('.cmj-popup-cancel');
                const confirm = dialog.querySelector('.cmj-popup-confirm');

                dialog.dataset.type = type;

                dialog.dir = isArabic() ? 'rtl' : 'ltr';

                const titles = {
                    success: translate('Success!', 'تم بنجاح!'),
                    error: translate('Something went wrong', 'حدث خطأ'),
                    warning: translate('Attention', 'تنبيه'),
                    danger: translate('Confirm Action', 'تأكيد العملية'),
                    info: translate('Notice', 'إشعار')
                };

                const icons = {
                    success: '\u2713',
                    error: '\u00D7',
                    warning: '!',
                    danger: '!',
                    info: 'i'
                };

                title.textContent = confirmation
                    ? translate('Confirm Action', 'تأكيد العملية')
                    : titles[type] || titles.info;

                icon.textContent = icons[type] || 'i';

                text.textContent = String(message ?? '');

                cancel.textContent = translate('Cancel', 'إلغاء');

                confirm.textContent = confirmation
                    ? translate('Confirm', 'تأكيد')
                    : translate('OK', 'حسناً');

                cancel.hidden = !confirmation;

                let accepted = false;

                confirm.onclick = function () {
                    accepted = true;
                    dialog.close();
                };

                cancel.onclick = function () {
                    dialog.close();
                };

                dialog.oncancel = function (event) {
                    event.preventDefault();
                    dialog.close();
                };

                dialog.onclose = function () {
                    resolve(accepted);
                };

                dialog.showModal();

                if (confirmation) {
                    cancel.focus();
                } else {
                    confirm.focus();
                }

            });
        }

        const result = queue.then(open);

        queue = result.catch(function () {});

        return result;
    }

    function confirmSubmit(event, message) {

        const form = event.target;

        if (approvedForms.has(form)) return;

        if (event.defaultPrevented) return;

        event.preventDefault();

        if (pendingForms.has(form)) return;

        pendingForms.add(form);

        const submitter = event.submitter;

        const danger = /delete|reject|cancel|حذف|رفض|إلغاء/i
            .test(message);

        showPopup(
            message,
            danger ? 'danger' : 'warning',
            true
        ).then(function (accepted) {

            if (!accepted || !form.isConnected) return;

            approvedForms.add(form);

            try {
                if (submitter && submitter.form === form) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }
            } finally {
                approvedForms.delete(form);
            }

        }).finally(function () {
            pendingForms.delete(form);
        });
    }

    window.CMJPopup = {

        alert: function (message, type = 'info') {
            return showPopup(message, type, false);
        },

        confirm: function (message, danger = false) {
            return showPopup(
                message,
                danger ? 'danger' : 'warning',
                true
            );
        },

        confirmSubmit: confirmSubmit
    };

    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (form.hasAttribute('data-cmj-confirm')) {

            confirmSubmit(
                event,
                form.dataset.cmjConfirm
            );
        }
    });

})();

(function () {

    function showServerMessages() {

        const messages = document.querySelectorAll(
            '[data-cmj-popup]'
        );

        messages.forEach(function (element) {

            const paragraphs = element.querySelectorAll('p');

            const message = paragraphs.length
                ? Array.from(paragraphs)
                    .map(p => p.textContent.trim())
                    .join('\n')
                : element.textContent.trim();

            if (message) {

                CMJPopup.alert(
                    message,
                    element.dataset.cmjPopup
                );

            }
        });
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            showServerMessages
        );

    } else {

        showServerMessages();

    }

})();
