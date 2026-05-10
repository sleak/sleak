/**
 * Tailwind gap utilities as static strings for reliable inclusion in the build.
 */
export const GAP_OPTIONS = [
    { label: '0', value: '0' },
    { label: '1', value: '1' },
    { label: '2', value: '2' },
    { label: '3', value: '3' },
    { label: '4', value: '4' },
    { label: '5', value: '5' },
];

const GAP_CLASSES = {
    '0': 'gap-0',
    '1': 'gap-1',
    '2': 'gap-2',
    '3': 'gap-3',
    '4': 'gap-4',
    '5': 'gap-5',
};

const DEFAULT_GAP = '3';

/**
 * @param {string|undefined} gap
 * @returns {string}
 */
export function getGapClass(gap) {
    return GAP_CLASSES[gap] ?? GAP_CLASSES[DEFAULT_GAP];
}
