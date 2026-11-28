document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('slotForm');
    const method = document.getElementById('slotMethod');
    const title = document.getElementById('formTitle');
    const save = document.getElementById('saveBtn');
    const cancel = document.getElementById('cancelBtn');

    const date = document.getElementById('date');
    const start = document.getElementById('startTime');
    const end = document.getElementById('endTime');
    const capacity = document.getElementById('capacity');
    const status = document.getElementById('status');

    function message(en, ar) {
        return localStorage.getItem('sq_lang') === 'ar' ? ar : en;
    }

    document.querySelectorAll('.slots-page .edit-btn')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const data = button.dataset;

                if (data.date !== data.endDate) {
                    alert(message(
                        'This slot spans multiple dates and cannot be edited using this form.',
                        'لا يمكن تعديل موعد يمتد لأكثر من يوم باستخدام هذا النموذج.'
                    ));
                    return;
                }

                form.action = data.url;
                method.disabled = false;

                date.value = data.date;
                start.value = data.start;
                end.value = data.end;
                capacity.value = data.capacity;
                status.value = data.status;

                title.textContent = 'Edit Time Slot';
                save.textContent = 'Update Time Slot';

                cancel.hidden = false;

                title.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

            });

        });

    cancel.addEventListener('click', function () {

        form.reset();

        form.action = form.dataset.storeUrl;
        method.disabled = true;

        title.textContent = 'Add Time Slot';
        save.textContent = 'Add Time Slot';

        cancel.hidden = true;

    });

    form.addEventListener('submit', function (event) {

        if (end.value <= start.value) {

            event.preventDefault();

            alert(message(
                'End time must be after start time.',
                'يجب أن يكون وقت النهاية بعد وقت البداية.'
            ));

        }

    });

    document.querySelectorAll('.delete-slot-form')
        .forEach(function (form) {

            form.addEventListener('submit', function (event) {

                if (!confirm(message(
                    'Are you sure you want to delete this time slot?',
                    'هل أنت متأكد من حذف هذا الموعد؟'
                ))) {
                    event.preventDefault();
                }

            });

        });

});