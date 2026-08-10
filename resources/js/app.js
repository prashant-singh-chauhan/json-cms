import $ from 'jquery';

// Expose jQuery globally so inline <script> blocks inside Blade views can use it.
// Vite bundles modules in their own scope, so without this `$` would be undefined there.
window.$ = window.jQuery = $;

$(function () {
    // Admin sidebar: toggle on mobile, and close it when the backdrop is tapped.
    const $sidebar = $('[data-sidebar]');
    const $backdrop = $('[data-sidebar-backdrop]');

    function closeSidebar() {
        $sidebar.addClass('-translate-x-full');
        $backdrop.addClass('hidden');
    }

    $('[data-sidebar-toggle]').on('click', function () {
        $sidebar.toggleClass('-translate-x-full');
        $backdrop.toggleClass('hidden');
    });

    $backdrop.on('click', closeSidebar);
    $('[data-sidebar-close]').on('click', closeSidebar);

    // Public site: mobile navigation panel toggle.
    $('[data-nav-toggle]').on('click', function () {
        const $panel = $('[data-nav-panel]');
        const isOpen = $panel.toggleClass('hidden').is(':visible');
        $(this).attr('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Dismissible flash messages.
    $('[data-flash-dismiss]').on('click', function () {
        $(this).closest('[data-flash]').remove();
    });

    // Any element with data-confirm asks before submitting or navigating.
    $('[data-confirm]').on('click', function (event) {
        if (! window.confirm($(this).data('confirm'))) {
            event.preventDefault();
        }
    });

    // service_tabs block: switch panels.
    $('[data-tabs]').each(function () {
        const $tabs = $(this);
        $tabs.on('click', '[data-tab-target]', function () {
            $tabs.find('[role="tab"]').attr('aria-selected', 'false');
            $(this).attr('aria-selected', 'true');
            $tabs.find('[data-tab-panel]').addClass('hidden');
            $tabs.find('#' + $(this).data('tab-target')).removeClass('hidden');
        });
    });

    // portfolio_grid block: filter cards by tag.
    $('[data-portfolio-filters]').each(function () {
        const $filters = $(this);
        const $grid = $filters.siblings('[data-portfolio-grid]');

        $filters.on('click', '[data-filter]', function () {
            const filter = String($(this).data('filter'));
            $filters.find('[data-filter]').attr('aria-pressed', 'false');
            $(this).attr('aria-pressed', 'true');

            $grid.find('article').each(function () {
                const tags = String($(this).data('tags') || '').split(' ');
                $(this).toggle(filter === '*' || tags.includes(filter));
            });
        });
    });

    // First-party conversion tracking on tagged links (WhatsApp, phone).
    $('[data-track-event]').on('click', function () {
        trackEvent($(this).data('track-event'));
    });

    initQuoteForm();
    initMetricCounters();
});

function csrfToken() {
    return $('meta[name="csrf-token"]').attr('content');
}

// POST a conversion event to the analytics endpoint (fire-and-forget).
function trackEvent(eventType) {
    fetch('/track', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken(), Accept: 'application/json' },
        body: JSON.stringify({ event_type: eventType, source_page: window.location.pathname }),
        keepalive: true,
    }).catch(() => {});
}

// quote_form block: submit via fetch, show inline errors or the success message.
function initQuoteForm() {
    const $form = $('[data-quote-form]');
    if (! $form.length) {
        return;
    }

    $form.on('submit', function (event) {
        event.preventDefault();
        const $f = $(this);
        const $status = $f.find('[data-form-status]');
        const $submit = $f.find('[type="submit"]');

        // Clear previous errors.
        $f.find('[data-error]').text('');
        $status.attr('hidden', true).removeClass().text('');
        $submit.prop('disabled', true);

        fetch($f.attr('action'), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken(), Accept: 'application/json' },
            body: new FormData(this),
        })
            .then(async (response) => {
                if (response.ok) {
                    this.reset();
                    $status.removeClass().addClass('rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-900')
                        .text($f.data('success') || 'Thank you! We will be in touch shortly.').removeAttr('hidden');
                    return;
                }

                if (response.status === 422) {
                    const { errors } = await response.json();
                    Object.keys(errors || {}).forEach((field) => {
                        const key = field.replace(/\.\d+$/, '');
                        $f.find('[data-error="' + key + '"]').text(errors[field][0]);
                    });
                    $status.removeClass().addClass('rounded-lg bg-red-50 px-4 py-3 text-sm text-red-900')
                        .text('Please check the highlighted fields.').removeAttr('hidden');
                    return;
                }

                throw new Error('Request failed');
            })
            .catch(() => {
                $status.removeClass().addClass('rounded-lg bg-red-50 px-4 py-3 text-sm text-red-900')
                    .text('Something went wrong. Please try again or contact us directly.').removeAttr('hidden');
            })
            .finally(() => $submit.prop('disabled', false));
    });
}

// Animate [data-counter] numbers from 0 when they scroll into view. The full
// original string (e.g. "50+", "24h") is preserved — only the leading number animates.
function initMetricCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (! counters.length || ! ('IntersectionObserver' in window) || reduceMotion) {
        return;
    }

    const animate = (el) => {
        const raw = el.getAttribute('data-counter-value') || el.textContent;
        const match = raw.match(/^(\D*)([\d.,]+)(.*)$/);
        if (! match) {
            return;
        }

        const [, prefix, digits, suffix] = match;
        const target = parseFloat(digits.replace(/,/g, ''));
        const duration = 1200;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            if (progress < 1) {
                el.textContent = prefix + Math.floor(progress * target).toLocaleString() + suffix;
                requestAnimationFrame(step);
            } else {
                el.textContent = raw;
            }
        };

        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animate(entry.target);
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.4 });

    counters.forEach((counter) => observer.observe(counter));
}
