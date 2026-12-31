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

    // Reveal anything that is on screen (or has already been scrolled past),
    // so jumping via an anchor or scrolling fast never leaves content hidden.
    const check = () => {
        const limit = window.innerHeight * 0.94;
        nodes.forEach((node) => {
            if (node.classList.contains('is-visible')) return;
            const rect = node.getBoundingClientRect();
            if (rect.top < limit) node.classList.add('is-visible');
        });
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
    requestAnimationFrame(check);
    window.setTimeout(check, 120);
}

function initProjectFilter() {
    const buttons = qsa('[data-filter]');
    const list = qs('[data-project-list]');
    const certList = qs('[data-certificate-list]');
    if (!buttons.length || !list || !certList) return;

    // When a visitor switches the toggle, the newly shown cards are revealed
    // immediately with a short stagger so they never stay invisible.
    const revealPanel = (target) => {
        qsa('.reveal', target).forEach((node, index) => {
            node.style.setProperty('--reveal-delay', `${Math.min(index, 5) * 55}ms`);
            node.classList.add('is-visible');
        });
    };

    const apply = (key, animate) => {
        buttons.forEach((btn) => {
            const active = btn.dataset.filter === key;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        const showCerts = key === 'certificates';
        list.hidden = showCerts;
        certList.hidden = !showCerts;

        if (animate) revealPanel(showCerts ? certList : list);
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => apply(btn.dataset.filter, true));
    });

    // Links such as "See certificates" open the showcase filter directly.
    qsa('[data-open-filter]').forEach((link) => {
        link.addEventListener('click', () => {
            apply(link.dataset.openFilter, true);
            const target = qs('#projects');
            if (!target) return;
            window.setTimeout(() => target.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'start' }), 0);
        });
    });
}

function boot() {
    initHeader();
    initMenu();
    initLocaleLink();
    initActiveNav();
    initReveal();
    initProjectFilter();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
