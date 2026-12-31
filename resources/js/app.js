import { qs, qsa, prefersReducedMotion } from './core/dom.js';

function initHeader() {
    const header = qs('[data-site-header]');
    if (!header) return;
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initMenu() {
    const menuBtn = qs('[data-menu-toggle]');
    const menu = qs('[data-mobile-menu]');
    if (!menuBtn || !menu) return;

    const setOpen = (open) => {
        menu.hidden = !open;
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    menuBtn.addEventListener('click', () => setOpen(menu.hidden));
    qsa('[data-mobile-link]', menu).forEach((link) => link.addEventListener('click', () => setOpen(false)));
    window.addEventListener('resize', () => {
        if (window.innerWidth > 860) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            setOpen(false);
            menuBtn.focus();
        }
    });
}

function initLocaleLink() {
    const localeLink = qs('[data-locale-link]');
    if (!localeLink) return;
    localeLink.addEventListener('click', () => {
        const hash = window.location.hash.replace(/^#/, '');
        try {
            const url = new URL(localeLink.href, window.location.href);
            if (hash) url.searchParams.set('fragment', hash);
            else url.searchParams.delete('fragment');
            localeLink.href = url.toString();
        } catch (e) { /* keep plain link */ }
    });
}

function initActiveNav() {
    const navLinks = qsa('[data-nav-link]');
    const sections = qsa('main [data-section]');
    if (!navLinks.length || !sections.length) return;

    const setActive = (id) => {
        navLinks.forEach((link) => {
            const match = (link.getAttribute('href') || '').endsWith(`#${id}`);
            link.classList.toggle('is-active', match);
            if (match) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
    };

    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) setActive(entry.target.id);
            });
        },
        { rootMargin: '-45% 0px -50% 0px', threshold: 0 },
    );
    sections.forEach((section) => observer.observe(section));
}

function initReveal() {
    const nodes = qsa('.reveal');
    if (!nodes.length) return;

    if (prefersReducedMotion()) {
        nodes.forEach((node) => node.classList.add('is-visible'));
        return;
    }

    let remaining = nodes.slice();

    // Reveal anything that is on screen (or has already been scrolled past),
    // so jumping via an anchor or scrolling fast never leaves content hidden.
    const check = () => {
        const limit = window.innerHeight * 0.94;
        remaining = remaining.filter((node) => {
            const rect = node.getBoundingClientRect();
            if (rect.top < limit) {
                node.classList.add('is-visible');
                return false;
            }
            return true;
        });
        if (!remaining.length) {
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onScroll);
        }
    };

    let ticking = false;
    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            ticking = false;
            check();
        });
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    // First paint: elements already on screen (the hero) animate in via CSS delay.
    requestAnimationFrame(check);
    window.setTimeout(check, 120);
}

function boot() {
    initHeader();
    initMenu();
    initLocaleLink();
    initActiveNav();
    initReveal();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
