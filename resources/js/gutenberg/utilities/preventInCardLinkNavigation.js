/**
 * Prevent following links inside a card while editing (RichText links, stray anchors).
 * Does not use stopPropagation so block selection and toolbar keep working.
 *
 * @param {import('react').MouseEvent} event
 */
export function preventInCardLinkNavigation(event) {
    const anchor = event.target.closest?.('a[href]');
    if (!anchor) {
        return;
    }

    const href = anchor.getAttribute('href');
    if (!href || href === '#' || href.startsWith('#')) {
        return;
    }

    event.preventDefault();
}
