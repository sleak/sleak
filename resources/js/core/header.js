/**
 * Header component for Alpine.js
 * Handles scroll detection and mobile menu state
 */
export function header(isTransparent = false, isDark = false, headerColor = null) {
    return {
        isTransparent: isTransparent,
        isDark: isDark,
        headerColor: headerColor,
        scrolled: false,
        dropdownMenuOpen: false,

        init() {
            this.updateScrollState();
            window.addEventListener('scroll', () => this.updateScrollState(), { passive: true });
        },

        updateScrollState() {
            this.scrolled = window.scrollY > 1;
        },

        get headerColorClass() {
            if (this.headerColor && !this.isTransparent) {
                return this.headerColor;
            }

            return '';
        },

        get headerInnerDynamicClasses() {
            return {
                'backdrop-blur-xl backdrop-saturate-200 contrast-more:backdrop-transparent': this.scrolled,
                'bg-gray-100/80': !this.isDark && !this.isTransparent && this.scrolled,
                'bg-gray-900/80 dark:bg-gray-100/80': this.isDark && !this.isTransparent && this.scrolled,
                'bg-white': !this.isDark && !this.isTransparent && !this.headerColor,
                'bg-gray-100': !this.isDark && !this.isTransparent && this.headerColor,
                'bg-gray-900 dark:bg-gray-100 ': this.isDark && !this.isTransparent && this.headerColor,
                'bg-transparent contrast-more:bg-white border-gray-300/30': !this.scrolled && this.isTransparent,
                'bg-white/80': this.isTransparent && this.scrolled,
                'alternate': (!this.scrolled && this.isDark && this.isTransparent) || (this.isDark && !this.isTransparent),
                [this.headerColorClass]: this.headerColorClass
            };
        },

        get headerElementDynamicClasses() {
            return {
                'fixed top-0 left-0 right-0 z-50': this.scrolled || this.isTransparent,
                'relative': !this.scrolled && !this.isTransparent
            };
        }
    }
}