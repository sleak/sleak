/**
 * Header component for Alpine.js
 * Handles scroll detection, header top visibility, and mobile menu state
 */
export function header(isTransparent = false, isDark = false, hasHeaderTop = false) {
    return {
        isTransparent: isTransparent,
        isDark: isDark,
        hasHeaderTop: hasHeaderTop,
        scrolled: false,
        showHeaderTop: true,
        lastScrollY: 0,
        scrollThreshold: 10,
        dropdownMenuOpen: false,
        mainMenuOpen: false,
        searchOpen: false,
        favoritesOpen: false,

        init() {
            this.updateScrollState();
            this.lastScrollY = window.scrollY;
            window.addEventListener('scroll', () => this.updateScrollState(), { passive: true });

            if (this.hasHeaderTop) {
                this.$nextTick(() => this.relocateAdminBar());
            }

            if (this.isTransparent) {
                this.$nextTick(() => this.setupHeaderHeightObserver());
            }

            this._onOffcanvasState = (e) => {
                const { ref, open } = e.detail ?? {};

                if (ref === 'offcanvas-menu') {
                    this.mainMenuOpen = !!open;
                } else if (ref === 'offcanvas-search') {
                    this.searchOpen = !!open;
                } else if (ref === 'offcanvas-favorites') {
                    this.favoritesOpen = !!open;
                }
            };

            window.addEventListener('offcanvas-state-changed', this._onOffcanvasState);
        },

        destroy() {
            window.removeEventListener('offcanvas-state-changed', this._onOffcanvasState);
        },

        setupHeaderHeightObserver() {
            const headerEl = this.$el.querySelector('header');
            if (!headerEl) return;

            const updateHeaderHeight = () => {
                const height = headerEl.offsetHeight;
                document.documentElement.style.setProperty('--header-height', `${height}px`);
            };

            updateHeaderHeight();

            const resizeObserver = new ResizeObserver(updateHeaderHeight);
            resizeObserver.observe(headerEl);

            window.addEventListener('resize', updateHeaderHeight);

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => {
                    resizeObserver.disconnect();
                    window.removeEventListener('resize', updateHeaderHeight);
                });
            }
        },

        relocateAdminBar() {
            const adminBar = document.getElementById('wpadminbar');
            const target = document.getElementById('header-top-admin-bar-target');

            if (adminBar && target) {
                target.appendChild(adminBar);
                adminBar.style.position = 'relative';
                adminBar.style.top = '';
            }
        },

        updateScrollState() {
            const currentScrollY = window.scrollY;
            this.scrolled = currentScrollY > 1;

            if (this.hasHeaderTop && Math.abs(currentScrollY - this.lastScrollY) > this.scrollThreshold) {
                this.showHeaderTop = currentScrollY < this.lastScrollY;
                this.lastScrollY = currentScrollY;
            } else if (this.hasHeaderTop) {
                this.lastScrollY = currentScrollY;
            }

            if (currentScrollY <= 1) {
                this.showHeaderTop = true;
            }
        },

        get headerInnerDynamicClasses() {
            return {
                'backdrop-blur-xl backdrop-saturate-200 contrast-more:backdrop-transparent': this.scrolled,
                'bg-gray-100/80': !this.isDark && !this.isTransparent && this.scrolled,
                'bg-gray-900/80 dark:bg-gray-100/80': this.isDark && !this.isTransparent && this.scrolled,
                'bg-white': !this.isDark && !this.isTransparent,
                'bg-gray-900 dark:bg-gray-100': this.isDark && !this.isTransparent,
                'bg-transparent contrast-more:bg-white border-gray-300/30': !this.scrolled && this.isTransparent,
                'bg-white/80': this.isTransparent && this.scrolled,
                'alternate': (!this.scrolled && this.isDark && this.isTransparent) || (this.isDark && !this.isTransparent)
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