document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll('.auto-filter-form');

    forms.forEach(function (form, index) {

        let timer;

        const key = 'admin-filter-' + location.pathname + '-' + index;

        const inputs = form.querySelectorAll(
            'input[type="text"], input[type="search"]'
        );

        const controls = form.querySelectorAll(
            'select, input[type="date"]'
        );

        const savedInput = sessionStorage.getItem(key);

        if (savedInput) {

            sessionStorage.removeItem(key);

            inputs.forEach(function (input) {

                if (input.name === savedInput) {

                    input.focus();

                    const end = input.value.length;

                    input.setSelectionRange(end, end);
                }

            });
        }

        inputs.forEach(function (input) {

            input.addEventListener('input', function () {

                clearTimeout(timer);

                timer = setTimeout(function () {

                    sessionStorage.setItem(key, input.name);

                    form.requestSubmit();

                }, 600);

            });

        });

        controls.forEach(function (control) {

            control.addEventListener('change', function () {

                clearTimeout(timer);

                form.requestSubmit();

            });

        });

        form.addEventListener('submit', function () {
            clearTimeout(timer);
        });

    });

});
