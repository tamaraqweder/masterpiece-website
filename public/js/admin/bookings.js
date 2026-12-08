document.addEventListener('DOMContentLoaded', function () {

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
