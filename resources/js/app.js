import './bootstrap';
import { initAnalytics } from './analytics';
import './charts';

function initReveal() {
    const items = [...document.querySelectorAll('[data-reveal]')];

    if (!items.length) {
        return;
    }

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduced || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));

        return;
    }

    items.forEach((el) => {
        const delay = Number(el.dataset.delay || 0);
        el.style.setProperty('--delay', `${delay}ms`);
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -35px 0px' },
    );

    items.forEach((el) => observer.observe(el));
}

function initReadingProgress() {
    const article = document.getElementById('article-body');
    const bar = document.getElementById('reading-progress');

    if (!article || !bar) {
        return;
    }

    const update = () => {
        const rect = article.getBoundingClientRect();
        const total = rect.height - window.innerHeight;
        const progress = total <= 0 ? 0 : Math.min(1, Math.max(0, -rect.top / total));
        bar.style.width = `${progress * 100}%`;
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
}

/* Load the shared rich text editor only on admin content forms, keeping
   the public bundle free of editor code and styles. */
function initPostEditor() {
    const roots = [...document.querySelectorAll('[data-post-editor]')];

    if (!roots.length) {
        return;
    }

    import('./post-editor')
        .then(({ initPostEditor: start }) => roots.forEach((root) => start(root)))
        .catch((error) => console.error('Post editor failed to load', error));
}

/* Ticks the hero ecosystem stats ("12" and "+148%") up from zero on every
   16s CSS loop. The loop clock is the .eco-app settle animation, so the
   count stays in sync with the scene and pauses while it is below the fold. */
function initEcoCounters() {
    const root = document.querySelector('.hero-ecosystem');
    const clock = root?.querySelector('.eco-app');

    if (!root || !clock || !('getAnimations' in Element.prototype)) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const counters = [...root.querySelectorAll('[data-count-to]')].map((el) => ({
        el,
        target: Number(el.dataset.countTo) || 0,
        last: null,
    }));

    if (!counters.length) {
        return;
    }

    const LOOP_MS = 16000;
    const COUNT_START = 0.24;
    const COUNT_END = 0.46;

    const render = (phase) => {
        const easing =
            phase >= COUNT_START && phase < COUNT_END
                ? 1 - (1 - (phase - COUNT_START) / (COUNT_END - COUNT_START)) ** 3
                : null;

        counters.forEach((counter) => {
            let value;

            if (easing === null) {
                value = phase < COUNT_START ? 0 : counter.target;
            } else {
                value = Math.round(counter.target * easing);
            }

            const text = String(value);

            if (counter.last !== text) {
                counter.el.textContent = text;
                counter.last = text;
            }
        });
    };

    const tick = () => {
        const animation = clock.getAnimations()[0];
        const time = animation && animation.currentTime !== null ? Number(animation.currentTime) : 0;
        const phase = (((time % LOOP_MS) + LOOP_MS) % LOOP_MS) / LOOP_MS;

        render(phase);
        window.requestAnimationFrame(tick);
    };

    if (root.classList.contains('is-visible')) {
        window.requestAnimationFrame(tick);

        return;
    }

    const observer = new MutationObserver(() => {
        if (root.classList.contains('is-visible')) {
            observer.disconnect();
            window.requestAnimationFrame(tick);
        }
    });

    observer.observe(root, { attributes: true, attributeFilter: ['class'] });
}

/* Rotating promotional banner beneath blog content. Shows one offer at a
   time, pauses on hover/focus and keeps the first offer static when alone. */
function initPromoBanner() {
    const banners = [...document.querySelectorAll('[data-promo-banner]')];

    if (!banners.length) {
        return;
    }

    const desktopMedia = window.matchMedia('(min-width: 768px)');

    const syncAlt = (banner) => {
        banner.querySelectorAll('[data-promo-picture]').forEach((picture) => {
            const img = picture.querySelector('img');

            if (!img) {
                return;
            }

            const nextAlt = desktopMedia.matches
                ? picture.dataset.desktopAlt
                : picture.dataset.mobileAlt;

            if (nextAlt && img.alt !== nextAlt) {
                img.alt = nextAlt;
            }
        });
    };

    const onMediaChange = () => banners.forEach(syncAlt);

    banners.forEach(syncAlt);

    if (typeof desktopMedia.addEventListener === 'function') {
        desktopMedia.addEventListener('change', onMediaChange);
    } else if (typeof desktopMedia.addListener === 'function') {
        desktopMedia.addListener(onMediaChange);
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    banners.forEach((banner) => {
        const slides = [...banner.querySelectorAll('[data-promo-slide]')];

        if (slides.length < 2) {
            banner.classList.add('is-static');

            return;
        }

        const interval = Math.max(2000, Number(banner.dataset.interval) || 6000);
        let index = 0;
        let timer = null;

        const show = (nextIndex) => {
            index = (nextIndex + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const active = slideIndex === index;

                slide.classList.toggle('is-active', active);

                if (active) {
                    slide.removeAttribute('aria-hidden');
                    slide.removeAttribute('tabindex');
                } else {
                    slide.setAttribute('aria-hidden', 'true');
                    slide.setAttribute('tabindex', '-1');
                }
            });
        };

        const stop = () => {
            if (timer !== null) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        const start = () => {
            if (timer !== null || reducedMotion || document.hidden) {
                return;
            }

            timer = window.setInterval(() => show(index + 1), interval);
        };

        banner.addEventListener('mouseenter', stop);
        banner.addEventListener('mouseleave', start);
        banner.addEventListener('focusin', stop);
        banner.addEventListener('focusout', (event) => {
            if (!banner.contains(event.relatedTarget)) {
                start();
            }
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stop();
            } else {
                start();
            }
        });

        start();
    });
}

function boot() {
    initReveal();
    initEcoCounters();
    initReadingProgress();
    initPostEditor();
    initPromoBanner();
    initAnalytics();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
