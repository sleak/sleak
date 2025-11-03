/**
 * Header component for Alpine.js
 * Handles scroll detection and mobile menu state
 */
export function header() {
    return {
        scrolled: false,
        dropdownMenuOpen: false,

        init() {
            this.updateScrollState();
            window.addEventListener('scroll', () => this.updateScrollState(), { passive: true });
        },

        updateScrollState() {
            this.scrolled = window.scrollY > 5;
        }
    }
}

