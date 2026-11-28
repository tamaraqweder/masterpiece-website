document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.view-btn[data-dialog]')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const modal = document.getElementById(
                    button.dataset.dialog
                );

                if (modal && !modal.open) {
                    modal.showModal();
                }

            });

        });

    document.querySelectorAll('[data-close-dialog]')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                button.closest('dialog').close();

            });

        });

    document.querySelectorAll('.cancel-booking-form')
        .forEach(function (form) {

            form.addEventListener('submit', function (event) {

                const message = localStorage.getItem('sq_lang') === 'ar'
                    ? 'هل أنت متأكد من إلغاء هذا الحجز؟'
                    : 'Are you sure you want to cancel this booking?';

                if (!confirm(message)) {
                    event.preventDefault();
                }

            });

        });

});