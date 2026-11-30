import { defineInit } from '@core/components/registry.js';

const PRESSABLE = '[data-press]';
const INERT = ':disabled, [aria-disabled="true"]';

// A native select opens its picker on pointerdown, and the picker can swallow
// the pointerup, so its press is released on a timer instead.
const SELECT_PRESS_MS = 180;

let bound = false;
let pressed = null;
let releaseTimer = null;

function pressableFrom(target) {
    const element = target instanceof Element ? target.closest(PRESSABLE) : null;

    if (!element || element.matches(INERT)) {
        return null;
    }

    return element;
}

function press(element) {
    release();
    pressed = element;
    element.dataset.pressed = '';

    if (element.tagName === 'SELECT') {
        releaseTimer = window.setTimeout(release, SELECT_PRESS_MS);
    }
}

function release() {
    window.clearTimeout(releaseTimer);
    releaseTimer = null;

    if (!pressed) {
        return;
    }

    delete pressed.dataset.pressed;
    pressed = null;
}

function onPointerDown(event) {
    if (event.button !== 0) {
        return;
    }

    const element = pressableFrom(event.target);

    if (element) {
        press(element);
    }
}

function onKeyDown(event) {
    if (event.repeat || !(event.target instanceof Element) || !event.target.matches(PRESSABLE)) {
        return;
    }

    const element = pressableFrom(event.target);

    if (!element) {
        return;
    }

    if (event.key === 'Enter' || (event.key === ' ' && element.tagName === 'BUTTON')) {
        press(element);
    }
}

function onKeyUp(event) {
    if (event.key === 'Enter' || event.key === ' ') {
        release();
    }
}

/**
 * Delegated press state for every [data-press] control, bound once on the document.
 */
export function initPress() {
    if (bound) {
        return;
    }

    bound = true;

    document.addEventListener('pointerdown', onPointerDown, { passive: true });
    document.addEventListener('pointerup', release, { passive: true });
    document.addEventListener('pointercancel', release, { passive: true });
    document.addEventListener('dragstart', release, { passive: true });
    document.addEventListener('keydown', onKeyDown);
    document.addEventListener('keyup', onKeyUp);
    window.addEventListener('blur', release);
}

export const descriptor = defineInit('press', initPress);
