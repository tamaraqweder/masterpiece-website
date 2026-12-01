document.addEventListener('DOMContentLoaded', function () {

    // Open Payment Details

    document.querySelectorAll('.payment-view-btn').forEach(button => {

        button.addEventListener('click', function () {

            const dialogId = this.dataset.dialog;
            const dialog = document.getElementById(dialogId);

            if (dialog) {
                dialog.showModal();
            }

        });

    });


    // Close Payment Details

    document.querySelectorAll('.payment-modal').forEach(dialog => {

        const closeBtn = dialog.querySelector('.payment-close-btn');

        if (closeBtn) {

            closeBtn.addEventListener('click', function () {
                dialog.close();
            });

        }

        // Close when clicking outside

        dialog.addEventListener('click', function (event) {

            if (event.target === dialog) {
                dialog.close();
            }

        });

    });

});