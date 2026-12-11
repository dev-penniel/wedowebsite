@php
    $ga4 = trim((string) setting('seo.ga4_id'));
    $gtm = trim((string) setting('seo.gtm_id'));
@endphp

@if ($ga4 || $gtm)
    <script>
        (function () {
            const ga4 = @json($ga4);
            const gtm = @json($gtm);
            let loaded = false;

            function inject(src, attributes) {
                const script = document.createElement('script');
                script.async = true;
                script.src = src;
                Object.entries(attributes || {}).forEach(([key, value]) => script.setAttribute(key, value));
                document.head.appendChild(script);
            }

            function load() {
                if (loaded || window.localStorage.getItem('wedo_consent') !== 'granted') {
                    return;
                }

                loaded = true;

                if (gtm) {
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
                    inject('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(gtm));
                }

                if (ga4) {
                    window.dataLayer = window.dataLayer || [];
                    window.gtag = function () { window.dataLayer.push(arguments); };
                    window.gtag('js', new Date());
                    window.gtag('config', ga4, { anonymize_ip: true });
                    inject('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(ga4));
                }
            }

            load();
            window.addEventListener('wedo:consent', (event) => {
                if (event.detail && event.detail.value === 'granted') {
                    load();
                }
            });
        })();
    </script>
@endif
