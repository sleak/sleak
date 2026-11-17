/**
 * Semantic gap roles for Gutenberg block editors.
 */
export const SPACE_OPTIONS = [
    { label: 'None', value: 'none' },
    { label: 'Subtle', value: 'subtle' },
    { label: 'Compact', value: 'compact' },
    { label: 'Default', value: 'default' },
    { label: 'Relaxed', value: 'relaxed' },
    { label: 'Large', value: 'large' },
];

export const GAP_OPTIONS = SPACE_OPTIONS;

const GAP_CLASSES = {
    none: 'gap-none',
    subtle: 'gap-subtle',
    compact: 'gap-compact',
    default: 'gap-default',
    relaxed: 'gap-relaxed',
    large: 'gap-large',
};

/**
 * @param {string|null|undefined|false} gap
 * @param {string} fallback
 * @returns {string}
 */
export function gapValue(gap, fallback = 'default') {
    if (gap === undefined || gap === null || gap === '' || gap === false) {
        return fallback;
    }

    const key = String(gap);

    return GAP_CLASSES[key] ? key : fallback;
}

/**
 * @param {string|null|undefined|false} gap
 * @returns {string}
 */
export function getGapClass(gap) {
    return GAP_CLASSES[gapValue(gap)];
}
