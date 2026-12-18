{{-- Google Analytics 4: production only, and only once a measurement ID is set (config/services.php → google_analytics). --}}
@php($measurementId = config('services.google_analytics.measurement_id'))

@if (filled($measurementId) && app()->isProduction())
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($measurementId) }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', @js($measurementId));

        // Lead clicks: WhatsApp, phone and email links anywhere on the site (mark contact_click as a key event in GA4).
        document.addEventListener('click', function (event) {
            var link = event.target.closest('a[href]');
            if (!link) { return; }

            var href = link.getAttribute('href');
            var method = href.indexOf('https://wa.me/') === 0 ? 'whatsapp'
                : href.indexOf('tel:') === 0 ? 'phone'
                : href.indexOf('mailto:') === 0 ? 'email'
                : null;

            if (method) {
                gtag('event', 'contact_click', { method: method, link_url: href, page_path: location.pathname });
            }
        });
    </script>
@endif
