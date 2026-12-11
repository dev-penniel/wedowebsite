const config = (() => {
    const el = document.getElementById('wedo-config');

    if (!el) {
        return {};
    }

    try {
        return JSON.parse(el.textContent);
    } catch (error) {
        return {};
    }
})();

let lastHeartbeat = Date.now();
let started = false;

function consentChoice() {
    if (document.cookie.includes('wedo_consent=granted')) {
        return 'granted';
    }

    if (document.cookie.includes('wedo_consent=denied')) {
        return 'denied';
    }

    return window.localStorage.getItem('wedo_consent');
}

function trackingAllowed() {
    if (!config.analyticsEnabled) {
        return false;
    }

    return !config.consentRequired || consentChoice() === 'granted';
}

function payload(extra = {}) {
    const params = new URLSearchParams(window.location.search);

    return {
        path: window.location.pathname,
        title: document.title,
        referrer: document.referrer || null,
        consent: consentChoice() === 'granted',
        language: navigator.language || null,
        timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || null,
        utm_source: params.get('utm_source'),
        utm_medium: params.get('utm_medium'),
        utm_campaign: params.get('utm_campaign'),
        utm_term: params.get('utm_term'),
        utm_content: params.get('utm_content'),
        ...extra,
    };
}

function post(body, beacon = false) {
    const endpoint = config.analyticsUrl || '/analytics/collect';
    const json = JSON.stringify(body);

    if (beacon && navigator.sendBeacon) {
        navigator.sendBeacon(endpoint, new Blob([json], { type: 'application/json' }));

        return;
    }

    fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: json,
        credentials: 'same-origin',
        keepalive: true,
    }).catch(() => {});
}

export function trackPageView() {
    if (!trackingAllowed()) {
        return;
    }

    post(payload({ type: 'pageview' }));
}

export function trackEvent(name, metadata = {}) {
    if (!trackingAllowed() || !name) {
        return;
    }

    post(payload({ type: 'event', name, metadata }));
}

function heartbeat(beacon = false) {
    if (!trackingAllowed()) {
        return;
    }

    const now = Date.now();
    const seconds = Math.min(120, Math.max(1, Math.round((now - lastHeartbeat) / 1000)));
    lastHeartbeat = now;

    post(payload({ type: 'heartbeat', seconds }), beacon);
}

export function initAnalytics() {
    if (started) {
        return;
    }

    started = true;
    trackPageView();
    lastHeartbeat = Date.now();

    window.setInterval(() => {
        if (document.visibilityState === 'visible') {
            heartbeat();
        }
    }, 15000);

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') {
            heartbeat(true);
        } else {
            lastHeartbeat = Date.now();
        }
    });

    window.addEventListener('pagehide', () => heartbeat(true));

    window.wedoTrack = trackEvent;

    document.addEventListener('wedo:consent', (event) => {
        if (event.detail?.value === 'granted' && !started) {
            initAnalytics();
        }
    });

    document.addEventListener('inquiry-submitted', (event) => {
        trackEvent('form_submit', { type: event.detail?.type || 'inquiry' });
    });

    document.addEventListener('click', (event) => {
        const target = event.target.closest('[data-track]');

        if (target) {
            trackEvent(target.getAttribute('data-track'), {
                label: target.getAttribute('data-track-label') || target.textContent.trim().slice(0, 80),
            });
        }
    });
}
