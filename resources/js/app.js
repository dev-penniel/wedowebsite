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

function boot() {
    initReveal();
    initReadingProgress();
    initAnalytics();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
