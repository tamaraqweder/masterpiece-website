document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.delete-user-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const language = localStorage.getItem('sq_lang');

            const message = language === 'ar'
                ? 'هل أنت متأكد من حذف هذا المستخدم؟'
                : 'Are you sure you want to delete this user?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }

        });

    });

});