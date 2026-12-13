/*
|--------------------------------------------------------------------------
| Nutmeg & Spice — site scripts
|--------------------------------------------------------------------------
| Plain JavaScript, loaded with defer so it runs after the HTML is parsed.
| Bootstrap's bundle and jQuery are loaded before it in the layout.
|
| Sections:
|   1. Tooltips
|   2. Client-side form validation
|   3. Password confirmation matching
|   4. Dismissible flash messages
|   5. Smooth scrolling
|   6. Reveal on scroll
|   7. "Open now" status
|   8. Menu filtering and search
|   9. Gallery lightbox
|  10. Contact form over Ajax (jQuery)
|  11. Confirm before deleting
|  12. Booking availability
|  13. Booking confirmation card
|  14. Light / dark mode
*/

document.addEventListener('DOMContentLoaded', function () {
    initTooltips();
    initValidation();
    initPasswordMatch();
    initSmoothScroll();
    initReveal();
    initOpenStatus();
    initMenuFilter();
    initLightbox();
    initContactForm();
    initConfirmations();
    initBooking();
    initThemeToggle();
});

/* 1. Tooltips ------------------------------------------------------------
   Any element with data-tooltip gets a small description bubble on hover
   and on keyboard focus. The bubble is a real element referenced by
   aria-describedby, so the text is announced to screen readers, and Escape
   dismisses it. Positions are clamped to the viewport. */

function initTooltips() {
    var triggers = document.querySelectorAll('[data-tooltip]');

    if (!triggers.length) {
        return;
    }

    var tooltip = document.createElement('div');
    tooltip.className = 'site-tooltip';
    tooltip.id = 'site-tooltip';
    tooltip.setAttribute('role', 'tooltip');
    tooltip.setAttribute('aria-hidden', 'true');
    document.body.appendChild(tooltip);

    var owner = null;

    var place = function (trigger) {
        var rect = trigger.getBoundingClientRect();
        var width = tooltip.offsetWidth;
        var height = tooltip.offsetHeight;
        var left = rect.left + rect.width / 2 - width / 2;
        var top = rect.top - height - 10;

        if (top < 8) {
            top = rect.bottom + 10;
        }

        left = Math.max(8, Math.min(left, window.innerWidth - width - 8));

        tooltip.style.left = left + 'px';
        tooltip.style.top = top + 'px';
    };

    var show = function (trigger) {
        owner = trigger;
        tooltip.textContent = trigger.getAttribute('data-tooltip');
        tooltip.classList.add('is-visible');
        tooltip.setAttribute('aria-hidden', 'false');
        trigger.setAttribute('aria-describedby', tooltip.id);
        place(trigger);
    };

    var hide = function () {
        if (!owner) {
            return;
        }

        owner.removeAttribute('aria-describedby');
        owner = null;
        tooltip.classList.remove('is-visible');
        tooltip.setAttribute('aria-hidden', 'true');
    };

    Array.prototype.forEach.call(triggers, function (trigger) {
        trigger.addEventListener('mouseenter', function () {
            show(trigger);
        });
        trigger.addEventListener('mouseleave', hide);
        trigger.addEventListener('focus', function () {
            show(trigger);
        });
        trigger.addEventListener('blur', hide);
        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                hide();
            }
        });
    });

    var reposition = function () {
        if (owner) {
            place(owner);
        }
    };

    window.addEventListener('resize', reposition);
    window.addEventListener('scroll', reposition, { passive: true });
}

/* 2. Client-side validation ----------------------------------------------
   The server validates again on submit, so this saves a round trip rather
   than being the only line of defence. */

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
    var invalid = form.querySelector(':invalid');

    if (invalid) {
        invalid.focus();
    }
}

/* 3. Password confirmation -----------------------------------------------
   Signing in and signing up share one page, so the two fields are found
   inside the form that opts in, never by a page-wide id. */

function initPasswordMatch() {
    document.querySelectorAll('form[data-password-match]').forEach(function (form) {
        var password = form.querySelector('input[name="password"]');
        var confirmation = form.querySelector('input[name="password_confirmation"]');

        if (!password || !confirmation) {
            return;
        }

        var check = function () {
            var mismatch = confirmation.value !== '' && confirmation.value !== password.value;
            confirmation.setCustomValidity(mismatch ? 'The two passwords do not match.' : '');
        };

        confirmation.addEventListener('input', check);
        password.addEventListener('input', check);
    });
}

/* 4. Flash messages ------------------------------------------------------ */

document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
    window.setTimeout(function () {
        bootstrap.Alert.getOrCreateInstance(alert).close();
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

/* 6. Reveal on scroll ----------------------------------------------------
   Elements marked with data-reveal fade up the first time they enter the
   viewport. The hidden state is applied here, so with JavaScript off every
   element stays visible. */

function initReveal() {
    var targets = document.querySelectorAll('[data-reveal]');

    if (!targets.length || !('IntersectionObserver' in window)) {
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    targets.forEach(function (target) {
        observer.observe(target);
    });
}

/* 7. "Open now" status ---------------------------------------------------
   Read from the reader's clock in the restaurant's own time zone, so the
   message is correct wherever the page is opened. Kitchen hours are Monday
   to Saturday, 11:00 to 22:00, Atlantic Standard Time. */

function initOpenStatus() {
    var status = document.querySelector('[data-open-now]');

    if (!status) {
        return;
    }

    var text = status.querySelector('[data-open-text]');

    var update = function () {
        var parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'America/Grenada',
            weekday: 'short',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        }).formatToParts(new Date());

        var values = {};
        parts.forEach(function (part) {
            values[part.type] = part.value;
        });

        var day = values.weekday;
        var hour = parseInt(values.hour, 10) % 24;
        var isOpen = day !== 'Sun' && hour >= 11 && hour < 22;

        status.classList.toggle('is-open', isOpen);
        status.classList.toggle('is-closed', !isOpen);
        text.textContent = isOpen
            ? 'Open now — the kitchen serves until 10:00 PM.'
            : 'Closed now — we open at 11:00 AM, Monday to Saturday.';
    };

    update();
    window.setInterval(update, 60000);
}

/* 8. Menu filtering and search -------------------------------------------
   Two controls narrow the same list: the section chips and the search box.
   A dish is shown only when it matches both, and a section with nothing
   left in it is hidden with its heading. */

function initMenuFilter() {
    var items = Array.prototype.slice.call(document.querySelectorAll('[data-menu-item]'));

    if (!items.length) {
        return;
    }

    var chips = document.querySelectorAll('[data-filter]');
    var search = document.querySelector('[data-menu-search]');
    var status = document.querySelector('[data-menu-status]');
    var empty = document.querySelector('[data-menu-empty]');
    var reset = document.querySelector('[data-menu-reset]');
    var sections = document.querySelectorAll('[data-category-section]');

    var activeCategory = 'all';
    var query = '';

    var apply = function () {
        var shown = 0;

        items.forEach(function (item) {
            var matchesCategory = activeCategory === 'all' || item.dataset.category === activeCategory;
            var matchesQuery = !query || item.dataset.name.indexOf(query) !== -1;
            var visible = matchesCategory && matchesQuery;

            item.hidden = !visible;
            if (visible) {
                shown++;
            }
        });

        sections.forEach(function (section) {
            var anyVisible = Array.prototype.some.call(
                section.querySelectorAll('[data-menu-item]'),
                function (item) { return !item.hidden; }
            );
            section.hidden = !anyVisible;
        });

        if (empty) {
            empty.hidden = shown !== 0;
        }

        if (status) {
            status.textContent = shown === items.length
                ? 'Showing all ' + shown + ' dishes.'
                : 'Showing ' + shown + ' of ' + items.length + ' dishes.';
        }
    };

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            activeCategory = chip.dataset.filter;

            chips.forEach(function (other) {
                var active = other === chip;
                other.classList.toggle('is-active', active);
                other.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            apply();
        });
    });

    if (search) {
        search.addEventListener('input', function () {
            query = search.value.trim().toLowerCase();
            apply();
        });
    }

    if (reset) {
        reset.addEventListener('click', function () {
            activeCategory = 'all';
            query = '';
            if (search) {
                search.value = '';
            }
            chips.forEach(function (chip, index) {
                var active = index === 0;
                chip.classList.toggle('is-active', active);
                chip.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            apply();
        });
    }
}

/* 9. Gallery lightbox ----------------------------------------------------
   Opens a photograph over the page, keeps the keyboard working (Escape to
   close, left and right arrows to move) and returns focus to the tile that
   opened it. */

function initLightbox() {
    var panel = document.querySelector('[data-lightbox-panel]');

    if (!panel) {
        return;
    }

    var tiles = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));
    var image = panel.querySelector('[data-lightbox-image]');
    var caption = panel.querySelector('[data-lightbox-caption]');
    var close = panel.querySelector('[data-lightbox-close]');
    var prev = panel.querySelector('[data-lightbox-prev]');
    var next = panel.querySelector('[data-lightbox-next]');
    var index = 0;
    var opener = null;

    var show = function (position) {
        index = (position + tiles.length) % tiles.length;
        var tile = tiles[index];

        image.src = tile.dataset.full;
        image.alt = tile.dataset.alt;
        caption.textContent = tile.dataset.caption;
    };

    var open = function (position, from) {
        opener = from;
        show(position);
        panel.hidden = false;
        document.body.style.overflow = 'hidden';
        close.focus();
    };

    var shut = function () {
        panel.hidden = true;
        document.body.style.overflow = '';
        if (opener) {
            opener.focus();
        }
    };

    tiles.forEach(function (tile, position) {
        tile.addEventListener('click', function () {
            open(position, tile);
        });
    });

    close.addEventListener('click', shut);
    prev.addEventListener('click', function () { show(index - 1); });
    next.addEventListener('click', function () { show(index + 1); });

    panel.addEventListener('click', function (event) {
        if (event.target === panel) {
            shut();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (panel.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            shut();
        } else if (event.key === 'ArrowLeft') {
            show(index - 1);
        } else if (event.key === 'ArrowRight') {
            show(index + 1);
        }
    });
}

/* 10. Contact form over Ajax (jQuery) ------------------------------------
   The form still works with scripting switched off: the browser posts it
   normally. When jQuery is available the message is sent in the background
   and the visitor gets the confirmation without the page moving. */

function initContactForm() {
    var form = document.querySelector('[data-contact-form]');

    if (!form || typeof window.jQuery === 'undefined') {
        return;
    }

    var $ = window.jQuery;
    var status = form.querySelector('[data-contact-status]');
    var submit = form.querySelector('[data-contact-submit]');

    form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
            return;
        }

        event.preventDefault();

        submit.disabled = true;
        status.textContent = 'Sending…';

        $.ajax({
            url: form.action,
            method: 'POST',
            data: $(form).serialize(),
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
            .done(function (response) {
                form.reset();
                form.classList.remove('was-validated');
                status.textContent = response.status;
                status.classList.add('text-success');
            })
            .fail(function (xhr) {
                status.classList.remove('text-success');

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var first = Object.values(xhr.responseJSON.errors)[0];
                    status.textContent = first ? first[0] : 'Please check the form and try again.';
                } else {
                    status.textContent = 'That did not send. Please try again.';
                }
            })
            .always(function () {
                submit.disabled = false;
            });
    });
}

/* 11. Confirm before deleting --------------------------------------------
   Any form carrying a data-confirm attribute asks once before it is sent.
   The dashboard uses it for deleting a message or a dish, where a mis-click
   cannot be undone. */

function initConfirmations() {
    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) {
            return;
        }

        if (!window.confirm(form.getAttribute('data-confirm'))) {
            event.preventDefault();
        }
    });
}

/* 12. Booking availability ------------------------------------------------
   The date and party size are a separate little form that asks the server
   which seating times can still take that party. Every answer is fetched
   from /book/availability, which counts the seats already booked, so the
   list on screen is the room as it actually is. With scripting off, the
   same form reloads the page and the server draws the list instead. */

function initBooking() {
    var controls = document.querySelector('[data-booking-controls]');

    if (!controls) {
        return;
    }

    var form = document.querySelector('[data-booking-form]');

    if (!form) {
        return;
    }

    var dateInput = controls.querySelector('[name="booking_date"]');
    var partyInput = controls.querySelector('[name="party_size"]');
    var hiddenDate = form.querySelector('[data-booking-date]');
    var hiddenParty = form.querySelector('[data-booking-party]');
    var list = form.querySelector('[data-booking-slot-list]');
    var status = form.querySelector('[data-booking-status]');
    var endpoint = controls.getAttribute('data-availability-url');

    if (!dateInput || !partyInput || !list || !endpoint) {
        return;
    }

    var refresh = function () {
        // Keep the hidden date the form posts in step with the picker, so the
        // booking is checked against the day the guest is looking at.
        if (hiddenDate) {
            hiddenDate.value = dateInput.value;
        }

        // The posted form carries the party size too — the server needs it to
        // seat the booking the guest actually asked for, and it is what the
        // confirmation card shows back.
        if (hiddenParty) {
            hiddenParty.value = partyInput.value;
        }

        status.textContent = 'Checking which tables are free…';
        list.setAttribute('aria-busy', 'true');

        var params = 'booking_date=' + encodeURIComponent(dateInput.value)
            + '&party_size=' + encodeURIComponent(partyInput.value);

        window.fetch(endpoint + '?' + params, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                renderSlots(list, data.slots || []);
                status.textContent = data.message || '';
            })
            .catch(function () {
                status.textContent = 'We could not refresh the times just now. Submit the form to check again.';
            })
            .finally(function () {
                list.removeAttribute('aria-busy');
            });
    };

    // With scripting on the picker never navigates; it just refreshes the list.
    controls.addEventListener('submit', function (event) {
        event.preventDefault();
        refresh();
    });

    dateInput.addEventListener('change', refresh);
    partyInput.addEventListener('change', refresh);

    // The offered times are radio inputs hidden inside their chips and the
    // form is novalidate, so section 2 stops a bad submit but the browser
    // shows nothing on the times themselves: a guest who never picked one
    // just watches the button do nothing. Say plainly what is missing.
    var slotError = form.querySelector('[data-booking-slot-error]');

    var markSlotError = function (show) {
        if (slotError) {
            slotError.hidden = !show;
        }

        list.classList.toggle('is-invalid', show);
    };

    form.addEventListener('submit', function () {
        if (form.checkValidity()) {
            markSlotError(false);

            return;
        }

        // Only blame the times when there was a time to pick. With no slots on
        // offer the grid already explains why, and the server answers on send.
        var offered = list.querySelectorAll('input[name="booking_time"]');

        markSlotError(offered.length > 0 && !form.querySelector('input[name="booking_time"]:checked'));
    });

    // Choosing a time clears the warning straight away.
    list.addEventListener('change', function () {
        if (form.querySelector('input[name="booking_time"]:checked')) {
            markSlotError(false);
        }
    });

    initBookingConfirmation(form, refresh);
}

/* 13. Booking confirmation card -------------------------------------------
   When scripting is on the request is sent in the background and the answer
   is shown in a modal, so the guest gets a clear confirmation without the
   page reloading. The same form still posts normally with scripting off. */

function initBookingConfirmation(form, refresh) {
    var modalEl = document.querySelector('[data-booking-modal]');

    if (!modalEl || typeof window.jQuery === 'undefined' || !window.bootstrap) {
        return;
    }

    var $ = window.jQuery;
    var modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
    var message = modalEl.querySelector('[data-booking-modal-message]');
    var details = modalEl.querySelector('[data-booking-modal-details]');
    var codeBlock = modalEl.querySelector('[data-booking-modal-code]');
    var codeValue = modalEl.querySelector('[data-booking-modal-code-value]');
    var status = form.querySelector('[data-booking-status]');
    var submit = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function (event) {
        // The validation in section 2 has already run by now and will have
        // stopped the submit when a field is wrong, so only take over when
        // the form is genuinely ready to send.
        if (!form.checkValidity()) {
            return;
        }

        event.preventDefault();

        if (submit) {
            submit.disabled = true;
        }

        if (status) {
            status.classList.remove('text-success');
            status.textContent = 'Reserving your table…';
        }

        $.ajax({
            url: form.action,
            method: 'POST',
            data: $(form).serialize(),
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
            .done(function (response) {
                if (message && response.status) {
                    message.textContent = response.status;
                }

                // The code is the guest's id at the door, so it gets its own
                // block rather than one line among the reservation details.
                if (codeBlock && codeValue) {
                    if (response.booking && response.booking.reference_label) {
                        codeValue.textContent = response.booking.reference_label;
                        codeBlock.hidden = false;
                    } else {
                        codeBlock.hidden = true;
                    }
                }

                fillBookingDetails(details, response.booking);
                modal.show();

                form.reset();
                form.classList.remove('was-validated');

                if (status) {
                    status.textContent = '';
                }

                // The seats just booked are spent, so redraw the free times.
                if (typeof refresh === 'function') {
                    refresh();
                }
            })
            .fail(function (xhr) {
                var text = 'That did not go through. Please try again.';

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var first = Object.values(xhr.responseJSON.errors)[0];
                    text = first ? first[0] : text;

                    // A time may have been taken between choosing and sending.
                    if (typeof refresh === 'function') {
                        refresh();
                    }
                }

                if (status) {
                    status.textContent = text;
                }
            })
            .always(function () {
                if (submit) {
                    submit.disabled = false;
                }
            });
    });
}

/* Lay the reservation details out inside the confirmation card. The values
   come from the server as plain text and go in as text, never as HTML. */
function fillBookingDetails(details, booking) {
    if (!details || !booking) {
        return;
    }

    while (details.firstChild) {
        details.removeChild(details.firstChild);
    }

    var rows = [
        ['When', booking.date],
        ['Time', booking.time],
        ['Party', booking.seats],
    ];

    rows.forEach(function (row) {
        if (!row[1]) {
            return;
        }

        var term = document.createElement('dt');
        term.textContent = row[0];

        var value = document.createElement('dd');
        value.textContent = row[1];

        details.appendChild(term);
        details.appendChild(value);
    });

    details.hidden = details.childElementCount === 0;
}

function renderSlots(list, slots) {
    // A refresh can land while the guest is choosing, so remember the slot
    // they had picked and put it back if it is still on offer.
    var previous = list.querySelector('input[name="booking_time"]:checked');
    var keep = previous ? previous.value : null;

    while (list.firstChild) {
        list.removeChild(list.firstChild);
    }

    if (!slots.length) {
        var empty = document.createElement('p');
        empty.className = 'booking-empty';
        empty.textContent = 'No tables are free for that party on that day. Try another date, or a smaller party.';
        list.appendChild(empty);
        return;
    }

    slots.forEach(function (slot) {
        var label = document.createElement('label');
        label.className = 'slot-chip';

        var input = document.createElement('input');
        input.type = 'radio';
        input.name = 'booking_time';
        input.value = slot.time;
        input.required = true;
        input.checked = slot.time === keep;

        var time = document.createElement('span');
        time.className = 'slot-chip__time';
        time.textContent = slot.label;

        var seats = document.createElement('span');
        seats.className = 'slot-chip__seats';
        seats.textContent = slot.seats_left + ' left';

        label.appendChild(input);
        label.appendChild(time);
        label.appendChild(seats);
        list.appendChild(label);
    });
}

/* 14. Light / dark mode ---------------------------------------------------
   The switch in the navigation flips data-bs-theme on <html>, which repaints
   the whole site from the dark block in css/app.css. The choice is remembered
   in localStorage; the head script reads it back before the first paint so
   there is no flash. First-time visitors start in light mode. */

function initThemeToggle() {
    var button = document.querySelector('[data-theme-toggle]');

    if (!button) {
        return;
    }

    var root = document.documentElement;
    var meta = document.querySelector('meta[name="theme-color"]');

    function isDark() {
        return root.getAttribute('data-bs-theme') === 'dark';
    }

    function sync() {
        var dark = isDark();
        var label = dark ? 'Switch to light mode' : 'Switch to dark mode';

        button.setAttribute('aria-label', label);
        button.setAttribute('aria-pressed', dark ? 'true' : 'false');
        button.setAttribute('title', label);

        if (meta) {
            meta.setAttribute('content', dark ? '#17130f' : '#fbf6ec');
        }
    }

    button.addEventListener('click', function () {
        var dark = !isDark();

        root.setAttribute('data-bs-theme', dark ? 'dark' : 'light');

        try {
            window.localStorage.setItem('theme', dark ? 'dark' : 'light');
        } catch (e) {
            // Private mode: the choice still holds for this page view.
        }

        sync();
    });

    sync();
}
