import { queryWithin } from '@core/components/query.js';
import { defineInit } from '@core/components/registry.js';

/**
 * Measured sliding pill for segmented controls whose options differ in width
 * (segment and tabs).
 *
 * Markup: a [data-pill-list] element holds a [data-pill] span and the options
 * as direct children. The active option is the one with aria-selected,
 * aria-pressed, or aria-current="page". Its offsetLeft and offsetWidth become
 * --pill-x and --pill-w on the list, which the pill reads. Parity, Alpine,
 * and React all set those attributes, so this one script serves the page and
 * the editor canvas. data-ready on the pill switches its transition on after
 * the first placement (see _pill.css), so it does not glide in on load.
 *
 * A list that does not fit scrolls sideways. data-pill-fade marks the edges
 * with hidden options (faded in _pill.css), and a newly active option is
 * scrolled into view.
 *
 * The theme switcher has equal-width options and moves its pill with
 * translateX, so it has no [data-pill-list] and this script leaves it alone.
 */

const ACTIVE = ':scope > :is([aria-selected="true"], [aria-pressed="true"], [aria-current="page"])';
const STATE_ATTRIBUTES = ['aria-selected', 'aria-pressed', 'aria-current'];

const tracked = new WeakMap();

function prefersReducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
}

function updateFade(list) {
    const max = list.scrollWidth - list.clientWidth;

    if (max <= 1) {
        list.removeAttribute('data-pill-fade');

        return;
    }

    const start = list.scrollLeft > 1;
    const end = list.scrollLeft < max - 1;

    list.setAttribute('data-pill-fade', start && end ? 'both' : (start ? 'start' : 'end'));
}

/**
 * Scroll the list (never the page) so the option is fully visible.
 */
function reveal(list, option, smooth) {
    const left = option.offsetLeft;
    const right = left + option.offsetWidth;

    if (left >= list.scrollLeft && right <= list.scrollLeft + list.clientWidth) {
        return;
    }

    list.scrollTo({
        left: left - (list.clientWidth - option.offsetWidth) / 2,
        behavior: smooth && !prefersReducedMotion() ? 'smooth' : 'auto',
    });
}

function place(list, pill, state) {
    const option = list.querySelector(ACTIVE);

    if (!option) {
        // Nothing active yet: keep the pill hidden (opacity-0 until data-ready).
        pill.removeAttribute('data-ready');
        updateFade(list);

        return;
    }

    list.style.setProperty('--pill-x', `${option.offsetLeft}px`);
    list.style.setProperty('--pill-w', `${option.offsetWidth}px`);

    // Only a new active option scrolls, so resizing never undoes the reader's own scrolling.
    if (option !== state.active) {
        reveal(list, option, state.active !== null);
        state.active = option;
    }

    updateFade(list);

    if (!pill.hasAttribute('data-ready')) {
        // Let the first position paint before the transition is switched on.
        window.requestAnimationFrame(() => pill.setAttribute('data-ready', ''));
    }
}

function track(list) {
    const pill = list.querySelector(':scope > [data-pill]');

    if (!pill || tracked.has(list)) {
        return null;
    }

    const state = { active: null };
    const update = () => place(list, pill, state);
    const onScroll = () => updateFade(list);

    list.addEventListener('scroll', onScroll, { passive: true });

    const changes = new MutationObserver(update);
    changes.observe(list, {
        subtree: true,
        childList: true,
        attributes: true,
        attributeFilter: STATE_ATTRIBUTES,
    });

    const resizes = typeof ResizeObserver === 'function' ? new ResizeObserver(update) : null;
    const observeSizes = () => {
        if (!resizes) {
            return;
        }

        resizes.disconnect();
        resizes.observe(list);
        Array.from(list.children).forEach((child) => {
            if (child !== pill) {
                resizes.observe(child);
            }
        });
    };

    // Options added later (a new tab in the editor) need their size watched too.
    const children = new MutationObserver(observeSizes);
    children.observe(list, { childList: true });

    observeSizes();
    update();
    document.fonts?.ready.then(update);

    const cleanup = () => {
        list.removeEventListener('scroll', onScroll);
        changes.disconnect();
        children.disconnect();
        resizes?.disconnect();
        tracked.delete(list);
    };

    tracked.set(list, cleanup);

    return cleanup;
}

export function initPills(root = document) {
    const cleanups = queryWithin(root, '[data-pill-list]')
        .map(track)
        .filter(Boolean);

    return () => cleanups.forEach((cleanup) => cleanup());
}

export const descriptor = defineInit('pill', initPills);
