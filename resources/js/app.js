import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Global dark-mode store. The initial class is applied inline in the layout
 * <head> (before CSS paints) to avoid a flash; this store keeps the toggle
 * state in sync afterwards.
 */
Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.dark = !this.dark;
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        document.documentElement.classList.toggle('dark', this.dark);
    },
});

/**
 * x-data="countUp" — animated number counter for KPI cards.
 * Reads the original text (plain number or "Rp1.234.567"), counts up with an
 * ease-out curve once the element scrolls into view, and preserves the
 * original prefix + Indonesian digit grouping.
 */
Alpine.data('countUp', () => ({
    init() {
        const el = this.$el;
        const original = el.textContent.trim();
        const match = original.match(/^([^\d\-]*)(-?[\d.,]+)([^\d]*)$/);

        if (!match) {
            return;
        }

        const target = parseInt(match[2].replace(/[.,]/g, ''), 10);

        if (Number.isNaN(target) || target === 0) {
            return;
        }

        const prefix = match[1];
        const suffix = match[3];
        const formatter = new Intl.NumberFormat('id-ID');
        const duration = Math.min(1600, 700 + Math.log10(Math.max(10, target)) * 180);

        const animate = () => {
            const start = performance.now();

            const frame = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = prefix + formatter.format(Math.round(target * eased)) + suffix;

                if (progress < 1) {
                    requestAnimationFrame(frame);
                }
            };

            requestAnimationFrame(frame);
        };

        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                observer.disconnect();
                animate();
            }
        }, { threshold: 0.4 });

        el.textContent = prefix + '0' + suffix;
        observer.observe(el);
    },
}));

/**
 * Scroll reveal: elements with [data-reveal] fade in when they enter the
 * viewport (styles live in app.css).
 */
const revealObserver = new IntersectionObserver(
    (entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                revealObserver.unobserve(entry.target);
            }
        }
    },
    { threshold: 0.12, rootMargin: '0px 0px -8% 0px' }
);

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-reveal]').forEach((el) => revealObserver.observe(el));
});

/**
 * Top progress bar on navigation: gives instant feedback while the next
 * page loads, mimicking a SPA transition.
 */
const startProgress = () => document.getElementById('nav-progress')?.classList.add('active');

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');

    if (
        !link ||
        event.ctrlKey || event.metaKey || event.shiftKey ||
        link.target === '_blank' ||
        link.hasAttribute('download') ||
        link.getAttribute('href').startsWith('#') ||
        link.origin !== window.location.origin
    ) {
        return;
    }

    startProgress();
});

document.addEventListener('submit', (event) => {
    if (!event.defaultPrevented) {
        startProgress();
    }
});

window.addEventListener('pageshow', () => {
    document.getElementById('nav-progress')?.classList.remove('active');
});

Alpine.start();

/**
 * PWA: register the service worker and expose the install prompt.
 */
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => {
            console.error('Service worker registration failed:', error);
        });
    });
}

window.deferredInstallPrompt = null;

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    window.deferredInstallPrompt = event;
    document.dispatchEvent(new CustomEvent('pwa-installable'));
});

window.promptPwaInstall = async () => {
    if (!window.deferredInstallPrompt) {
        return;
    }

    window.deferredInstallPrompt.prompt();
    await window.deferredInstallPrompt.userChoice;
    window.deferredInstallPrompt = null;
};
