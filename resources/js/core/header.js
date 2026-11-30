import { defineComponent } from '@core/components/registry.js';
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
            this._onScroll = () => this.updateScrollState();
            window.addEventListener('scroll', this._onScroll, { passive: true });

            if (this.hasHeaderTop) {
                this.$nextTick(() => this.relocateAdminBar());
            }

            if (this.isTransparent) {
                this.$nextTick(() => this.setupHeaderHeightObserver());
            }

            this._onDrawerState = (e) => {
                const { ref, open } = e.detail ?? {};

                if (ref === 'drawer-menu') {
                    this.mainMenuOpen = !!open;
                } else if (ref === 'drawer-search') {
                    this.searchOpen = !!open;
                } else if (ref === 'drawer-favorites') {
                    this.favoritesOpen = !!open;
                }
            };

            window.addEventListener('drawer-state-changed', this._onDrawerState);
        },

        destroy() {
            window.removeEventListener('drawer-state-changed', this._onDrawerState);

            if (this._onScroll) {
                window.removeEventListener('scroll', this._onScroll);
            }

            this._headerResize?.disconnect();

            if (this._onHeaderResize) {
                window.removeEventListener('resize', this._onHeaderResize);
            }
        },

        setupHeaderHeightObserver() {
            const headerEl = this.$el.querySelector('header');
            if (!headerEl) return;

            const updateHeaderHeight = () => {
                const height = headerEl.offsetHeight;
                document.documentElement.style.setProperty('--header-height', `${height}px`);
            };

            updateHeaderHeight();

            this._headerResize = new ResizeObserver(updateHeaderHeight);
            this._headerResize.observe(headerEl);
            this._onHeaderResize = updateHeaderHeight;
            window.addEventListener('resize', this._onHeaderResize);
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
                'bg-page/80 contrast-more:bg-page': this.scrolled,
                'bg-page': !this.scrolled && !this.isTransparent,
                'bg-transparent contrast-more:bg-page border-header-border': !this.scrolled && this.isTransparent,
                'dark': (!this.scrolled && this.isDark && this.isTransparent) || (this.isDark && !this.isTransparent)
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

export const descriptor = defineComponent('header', header);
