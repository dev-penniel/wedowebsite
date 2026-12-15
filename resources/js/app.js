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

/* Load the rich text editor only on admin post forms, keeping the public
   bundle free of editor code and styles. */
function initPostEditor() {
    const root = document.querySelector('[data-post-editor]');

    if (!root) {
        return;
    }

    import('./post-editor')
        .then(({ initPostEditor: start }) => start(root))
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

function boot() {
    initReveal();
    initEcoCounters();
    initReadingProgress();
    initPostEditor();
    initAnalytics();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
