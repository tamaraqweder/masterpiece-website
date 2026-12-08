document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll('.auto-filter-form');

    forms.forEach(function (form) {

        let timer;

        const inputs = form.querySelectorAll(
            'input[type="text"], input[type="search"]'
        );

        const controls = form.querySelectorAll(
            'select, input[type="date"]'
        );

        inputs.forEach(function (input) {

            input.addEventListener('input', function () {

                clearTimeout(timer);

                timer = setTimeout(function () {
                    form.requestSubmit();
                }, 400);

            });

        });

        controls.forEach(function (control) {

            control.addEventListener('change', function () {

                clearTimeout(timer);
                form.requestSubmit();

            });

        });

    });

});
