/**
 * Apply vertical spacing classes for Gutenberg block layouts.
 *
 * Uses both space-y-* (frontend) and space-nested-y-* (editor wrapper divs).
 *
 * @param {import('@utilities/classFactory').default} classFactory
 * @param {number|null|undefined} verticalSpacing
 * @param {Record<string, Record<number, string>>} commonConfig
 */
export default function applyVerticalSpacing(classFactory, verticalSpacing, commonConfig) {
    if (verticalSpacing === null || verticalSpacing === undefined) {
        return;
    }

    const spacingClass = commonConfig.verticalSpacing?.[verticalSpacing];
    const nestedClass = commonConfig.verticalSpacingNested?.[verticalSpacing];

    if (spacingClass) {
        classFactory.apply(spacingClass);
    }

    if (nestedClass) {
        classFactory.apply(nestedClass);
    }
}
