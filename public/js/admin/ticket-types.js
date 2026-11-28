document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('ticketModal');
    const form = document.getElementById('ticketForm');

    const modalTitle = document.getElementById('ticketModalTitle');
    const formMethod = document.getElementById('ticketFormMethod');
    const editId = document.getElementById('ticketEditId');

    const nameInput = document.getElementById('ticketName');
    const descriptionInput = document.getElementById('ticketDescription');
    const priceInput = document.getElementById('ticketPrice');

    const submitBtn = document.getElementById('ticketSubmitBtn');
    const addBtn = document.getElementById('addTicketBtn');

    const closeBtn = document.getElementById('closeTicketModal');
    const cancelBtn = document.getElementById('cancelTicketModal');

    const storeUrl = form.dataset.storeUrl;


    // Current Language

    function isArabic() {
        return localStorage.getItem('sq_lang') === 'ar';
    }


    // Add Ticket

    addBtn.addEventListener('click', function () {

        form.reset();

        form.action = storeUrl;

        formMethod.disabled = true;

        editId.value = '';

        nameInput.value = '';
        descriptionInput.value = '';
        priceInput.value = '';

        modalTitle.textContent = 'Add Ticket Type';

        submitBtn.textContent = 'Save';

        modal.showModal();

    });


    // Edit Ticket

    document.querySelectorAll('.ticket-edit-btn').forEach(button => {

        button.addEventListener('click', function () {

            form.action = this.dataset.url;

            formMethod.disabled = false;

            editId.value = this.dataset.id;

            nameInput.value = this.dataset.name;

            descriptionInput.value = this.dataset.description;

            priceInput.value = this.dataset.price;

            modalTitle.textContent = 'Edit Ticket Type';

            submitBtn.textContent = 'Update';

            modal.showModal();

        });

    });


    // Close Modal

    closeBtn.addEventListener('click', function () {

        modal.close();

    });

    cancelBtn.addEventListener('click', function () {

        modal.close();

    });


    // Delete Confirmation

    document.querySelectorAll('.ticket-delete-form').forEach(form => {

        form.addEventListener('submit', function (event) {

            const message = isArabic()
                ? 'هل أنت متأكد من حذف نوع التذكرة؟'
                : 'Are you sure you want to delete this ticket type?';

            if (!confirm(message)) {

                event.preventDefault();

            }

        });

    });


    // Activate / Deactivate Confirmation

    document.querySelectorAll('.ticket-status-form').forEach(form => {

        form.addEventListener('submit', function (event) {

            const button = form.querySelector('.ticket-toggle-btn');

            const isActive = button.classList.contains('deactivate-btn');

            let message;

            if (isActive) {

                message = isArabic()
                    ? 'هل أنت متأكد من إيقاف هذه التذكرة؟'
                    : 'Are you sure you want to deactivate this ticket?';

            } else {

                message = isArabic()
                    ? 'هل أنت متأكد من تفعيل هذه التذكرة؟'
                    : 'Are you sure you want to activate this ticket?';

            }

            if (!confirm(message)) {

                event.preventDefault();

            }

        });

    });


    // Restore Form After Validation Error

    if (document.querySelector('.ticket-validation-errors')) {

        const oldEditId = form.dataset.oldEditId;

        if (oldEditId) {

            form.action = storeUrl.replace(/\/$/, '') + '/' + encodeURIComponent(oldEditId);

            formMethod.disabled = false;

            editId.value = oldEditId;

            modalTitle.textContent = 'Edit Ticket Type';

            submitBtn.textContent = 'Update';

        } else {

            form.action = storeUrl;

            formMethod.disabled = true;

            editId.value = '';

            modalTitle.textContent = 'Add Ticket Type';

            submitBtn.textContent = 'Save';

        }

        modal.showModal();

    }

});