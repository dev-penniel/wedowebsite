<div
    x-data="{
        open: false,
        init() {
            const choice = window.localStorage.getItem('wedo_consent');
            this.open = !choice && {{ setting_bool('cookies.enabled', true) ? 'true' : 'false' }};
        },
        choose(value) {
            window.localStorage.setItem('wedo_consent', value);
            document.cookie = 'wedo_consent=' + (value === 'granted' ? 'granted' : 'denied') + '; path=/; max-age=15552000; samesite=lax';
            this.open = false;
            window.dispatchEvent(new CustomEvent('wedo:consent', { detail: { value } }));
        }
    }"
    x-on:open-cookie-banner.window="open = true"
    x-show="open"
    x-cloak
    x-transition.opacity
    class="cookie-banner"
    role="dialog"
    aria-modal="false"
    aria-live="polite"
    aria-label="Cookie preferences"
>
    <div class="flex flex-col gap-1 md:flex-row md:items-start md:justify-between md:gap-8">
        <div>
            <h2>{{ setting('cookies.title') }}</h2>
            <p>{{ setting('cookies.body') }}</p>
        </div>
        <div class="flex flex-col gap-3">
            <div class="cookie-actions">
                <button type="button" class="button button-orange" @click="choose('granted')">
                    {{ setting('cookies.accept') }}
                </button>
                <button type="button" class="button button-light" style="background:#2a2a27;color:#fff" @click="choose('denied')">
                    {{ setting('cookies.decline') }}
                </button>
            </div>
            <a href="{{ url(setting('cookies.policy_url', '/cookie-policy')) }}" class="cookie-link md:text-right">Read our cookie policy</a>
        </div>
    </div>
</div>
