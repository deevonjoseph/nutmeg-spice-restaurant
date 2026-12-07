/*
|--------------------------------------------------------------------------
| Nutmeg & Spice — site scripts
|--------------------------------------------------------------------------
| Plain JavaScript, loaded with defer so it runs after the HTML is parsed.
| Bootstrap's bundle is loaded just before this file in the layout and
| provides the tooltip and alert components used below.
|
| What lives here:
|   1. Tooltips on any element that asks for one
|   2. Client-side validation for forms marked with data-validate
|   3. Password confirmation matching on the registration form
|   4. Dismissible flash messages
|   5. Smooth scrolling for in-page links
*/

document.addEventListener('DOMContentLoaded', function () {
    initTooltips();
    initValidation();
    initPasswordMatch();
    initSmoothScroll();
});

/* 1. Tooltips ------------------------------------------------------------ */

function initTooltips() {
    if (typeof bootstrap === 'undefined') {
        return;
    }

    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
        new bootstrap.Tooltip(element, { trigger: 'hover focus' });
    });
}

/* 2. Client-side validation ----------------------------------------------
   The server validates again on submit, so this is a courtesy that saves a
   round trip rather than the only line of defence. */

function initValidation() {
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                focusFirstInvalid(form);
            }

            form.classList.add('was-validated');
        });
    });
}

function focusFirstInvalid(form) {
    var firstInvalid = form.querySelector(':invalid:not(:nth-of-type(1))') || form.querySelector(':invalid');

    if (firstInvalid) {
        firstInvalid.focus();
    }
}

/* 3. Password confirmation -----------------------------------------------
   Keeps the two fields on the registration form honest before the request
   is sent, using the browser's own setCustomValidity message. */

function initPasswordMatch() {
    var password = document.getElementById('password');
    var confirmation = document.getElementById('password_confirmation');

    if (!password || !confirmation) {
        return;
    }

    var check = function () {
        var mismatch = confirmation.value !== '' && confirmation.value !== password.value;
        confirmation.setCustomValidity(mismatch ? 'The two passwords do not match.' : '');
    };

    confirmation.addEventListener('input', check);
    password.addEventListener('input', check);
}

/* 4. Flash messages ------------------------------------------------------
   Bootstrap already handles the close button; this also dismisses the
   message on its own after a few seconds so it does not sit on the page. */

document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
    window.setTimeout(function () {
        var instance = bootstrap.Alert.getOrCreateInstance(alert);
        instance.close();
    }, 6000);
});

/* 5. Smooth scrolling ---------------------------------------------------- */

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            var target = document.querySelector(link.getAttribute('href'));

            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            target.focus({ preventScroll: true });
        });
    });
}
