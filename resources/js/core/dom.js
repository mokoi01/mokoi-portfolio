export const qs = (selector, root = document) => root.querySelector(selector);
export const qsa = (selector, root = document) => Array.from(root.querySelectorAll(selector));

export const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

export const rand = (min, max) => Math.random() * (max - min) + min;
export const randInt = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

export function shuffle(list) {
    const arr = list.slice();
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}

export function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

/** Fill :placeholder tokens in a localized UI string. */
export function fill(template, params = {}) {
    return String(template ?? '').replace(/:([a-z_]+)/gi, (match, key) =>
        Object.prototype.hasOwnProperty.call(params, key) ? String(params[key]) : match,
    );
}

/** 0:07 style clock from seconds. */
export function formatClock(seconds) {
    const total = Math.max(0, Math.floor(seconds));
    const m = Math.floor(total / 60);
    const s = total % 60;
    return `${m}:${String(s).padStart(2, '0')}`;
}

export function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function onMediaChange(query, handler) {
    if (!window.matchMedia) return () => {};
    const mql = window.matchMedia(query);
    const listener = (event) => handler(event.matches);
    if (mql.addEventListener) mql.addEventListener('change', listener);
    else if (mql.addListener) mql.addListener(listener);
    return () => {
        if (mql.removeEventListener) mql.removeEventListener('change', listener);
        else if (mql.removeListener) mql.removeListener(listener);
    };
}

/** Set text on an element only when it changed. */
export function setText(node, text) {
    if (!node) return;
    const value = String(text);
    if (node.textContent !== value) node.textContent = value;
}

export function setClass(node, name, on) {
    if (!node) return;
    node.classList.toggle(name, Boolean(on));
}
