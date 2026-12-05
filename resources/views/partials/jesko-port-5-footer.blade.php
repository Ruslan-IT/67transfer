{{-- Site footer + cookie consent for /home-compact-test-5 only. Reuses main partials. --}}
@php
    /** @var array<string, mixed> $cookieConsent */
@endphp

<div class="tp-site-footer">
    @include('partials.home-footer')
</div>

@include('partials.cookie-consent', ['cookieConsent' => $cookieConsent])

<script>
(function () {
    var body = document.body;
    if (!body) return;

    var cookieOwnsLenisLock = false;

    function syncLenisLock() {
        if (body.classList.contains('cookie-open')) {
            body.setAttribute('data-lenis-prevent', '');
            cookieOwnsLenisLock = true;
            return;
        }

        if (cookieOwnsLenisLock) {
            body.removeAttribute('data-lenis-prevent');
            cookieOwnsLenisLock = false;
        }
    }

    new MutationObserver(syncLenisLock).observe(body, {
        attributes: true,
        attributeFilter: ['class'],
    });
})();
</script>
