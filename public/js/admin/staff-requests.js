document.querySelectorAll('.staff-table .admin-actions form').forEach(form => {

    form.addEventListener('submit', function (event) {

        const isArabic = localStorage.getItem('sq_lang') === 'ar';

        const isApprove = form.querySelector('.action-approve');

        let message;

        if (isApprove) {
            message = isArabic
                ? 'هل أنت متأكد من قبول الموظف؟'
                : 'Are you sure you want to approve this staff member?';
        } else {
            message = isArabic
                ? 'هل أنت متأكد من رفض الموظف؟'
                : 'Are you sure you want to reject this staff member?';
        }

        if (!confirm(message)) {
            event.preventDefault();
        }
    });

});