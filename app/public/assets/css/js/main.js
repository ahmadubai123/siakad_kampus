document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | Bootstrap Tooltip
    |--------------------------------------------------------------------------
    */
    const tooltipTriggerList = document.querySelectorAll(
        '[data-bs-toggle="tooltip"]'
    );

    if (typeof bootstrap !== 'undefined') {

        tooltipTriggerList.forEach(element => {

            new bootstrap.Tooltip(element);

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Bootstrap Popover
    |--------------------------------------------------------------------------
    */
    const popoverTriggerList = document.querySelectorAll(
        '[data-bs-toggle="popover"]'
    );

    if (typeof bootstrap !== 'undefined') {

        popoverTriggerList.forEach(element => {

            new bootstrap.Popover(element);

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Auto Focus First Input
    |--------------------------------------------------------------------------
    */
    const firstInput = document.querySelector(
        'input:not([type="hidden"])'
    );

    if (firstInput) {
        firstInput.focus();
    }

    /*
    |--------------------------------------------------------------------------
    | Auto Uppercase NIM
    |--------------------------------------------------------------------------
    */
    const nimInput = document.querySelector('#nim');

    if (nimInput) {

        nimInput.addEventListener('input', function () {

            this.value = this.value.replace(/\s/g, '');

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Password Toggle
    |--------------------------------------------------------------------------
    */
    const togglePassword = document.querySelector(
        '#togglePassword'
    );

    const passwordInput = document.querySelector(
        '#password'
    );

    if (togglePassword && passwordInput) {

        togglePassword.addEventListener('click', () => {

            const type =
                passwordInput.getAttribute('type') === 'password'
                    ? 'text'
                    : 'password';

            passwordInput.setAttribute('type', type);

            togglePassword.classList.toggle('active');

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Form Validation
    |--------------------------------------------------------------------------
    */
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach(form => {

        form.addEventListener('submit', event => {

            if (!form.checkValidity()) {

                event.preventDefault();
                event.stopPropagation();

            }

            form.classList.add('was-validated');

        });

    });

    /*
    |--------------------------------------------------------------------------
    | Prevent Double Submit
    |--------------------------------------------------------------------------
    */
    const submitButtons = document.querySelectorAll(
        'button[type="submit"]'
    );

    submitButtons.forEach(button => {

        button.addEventListener('click', () => {

            const form = button.closest('form');

            if (form && form.checkValidity()) {

                button.disabled = true;

                button.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

            }

        });

    });

    /*
    |--------------------------------------------------------------------------
    | Preview Upload Foto
    |--------------------------------------------------------------------------
    */
    const photoInput = document.querySelector('#foto');
    const photoPreview = document.querySelector('#previewFoto');

    if (photoInput && photoPreview) {

        photoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (e) {

                photoPreview.src = e.target.result;

            };

            reader.readAsDataURL(file);

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Back To Top
    |--------------------------------------------------------------------------
    */
    const backToTop = document.querySelector('#backToTop');

    if (backToTop) {

        window.addEventListener('scroll', () => {

            if (window.scrollY > 300) {

                backToTop.style.display = 'block';

            } else {

                backToTop.style.display = 'none';

            }

        });

        backToTop.addEventListener('click', () => {

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        });

    }

});