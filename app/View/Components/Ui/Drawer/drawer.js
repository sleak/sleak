import { defineComponent } from '@core/components/registry.js';

export function drawer() {
    return {
        open: false,
        position: 'end',
        size: 'md',

        init() {
            if (this.$el.dataset.position) {
                this.position = this.$el.dataset.position;
            }

            if (this.$el.dataset.size) {
                this.size = this.$el.dataset.size;
            }

            const ref = this.$el.dataset.ref;

            if (ref) {
                this._openDrawer = () => {
                    this.open = true;
                };

                window.addEventListener(`open-drawer-${ref}`, this._openDrawer);
                this.$el.addEventListener(`open-drawer-${ref}`, this._openDrawer);
            }

            this._closeAllDrawers = () => {
                this.open = false;
            };

            window.addEventListener('close-all-drawers', this._closeAllDrawers);

            this.$watch('open', (isOpen) => {
                if (ref) {
                    window.dispatchEvent(new CustomEvent('drawer-state-changed', {
                        detail: { ref, open: isOpen },
                    }));
                }

                const panel = this.$refs.panel;
                const search = panel?.querySelector('input[type="search"]');

                if (!isOpen) {
                    search?.blur();

                    return;
                }

                if (this.$el.dataset.autofocus === 'false') {
                    return;
                }

                setTimeout(() => {
                    if (!this.open) {
                        return;
                    }

                    if (search) {
                        search.focus();

                        return;
                    }

                    panel?.focus();
                }, 100);
            });
        },

        destroy() {
            const ref = this.$el.dataset.ref;

            if (ref && this._openDrawer) {
                window.removeEventListener(`open-drawer-${ref}`, this._openDrawer);
                this.$el.removeEventListener(`open-drawer-${ref}`, this._openDrawer);
            }

            if (this._closeAllDrawers) {
                window.removeEventListener('close-all-drawers', this._closeAllDrawers);
            }
        },

        get transitionClasses() {
            const classes = {
                'x-transition:enter-start': ['opacity-0'],
                'x-transition:enter-end': ['opacity-100'],
                'x-transition:leave-start': ['opacity-100'],
                'x-transition:leave-end': ['opacity-0'],
            };

            if (this.position === 'start') {
                classes['x-transition:enter-start'].push('-translate-x-14', 'rtl:translate-x-14');
                classes['x-transition:enter-end'].push('translate-x-0');
                classes['x-transition:leave-start'].push('translate-x-0');
                classes['x-transition:leave-end'].push('-translate-x-14', 'rtl:translate-x-14');
            } else if (this.position === 'end') {
                classes['x-transition:enter-start'].push('translate-x-14', 'rtl:-translate-x-14');
                classes['x-transition:enter-end'].push('translate-x-0');
                classes['x-transition:leave-start'].push('translate-x-0');
                classes['x-transition:leave-end'].push('translate-x-14', 'rtl:-translate-x-14');
            } else if (this.position === 'top') {
                classes['x-transition:enter-start'].push('-translate-y-10');
                classes['x-transition:enter-end'].push('translate-y-0');
                classes['x-transition:leave-start'].push('translate-y-0');
                classes['x-transition:leave-end'].push('-translate-y-10');
            } else if (this.position === 'bottom') {
                classes['x-transition:enter-start'].push('translate-y-10');
                classes['x-transition:enter-end'].push('translate-y-0');
                classes['x-transition:leave-start'].push('translate-y-0');
                classes['x-transition:leave-end'].push('translate-y-10');
            }

            return Object.fromEntries(
                Object.entries(classes).map(([key, value]) => [key, value.join(' ')]),
            );
        },

        get containerClasses() {
            const widths = {
                xs: 'sm:max-w-sm',
                sm: 'sm:max-w-md',
                md: 'sm:max-w-lg',
                lg: 'sm:max-w-2xl',
                xl: 'sm:max-w-4xl',
                xxl: 'sm:max-w-5xl',
            };
            const heights = {
                xs: 'sm:max-h-[min(16rem,calc(100dvh-2rem))]',
                sm: 'sm:max-h-[min(20rem,calc(100dvh-2rem))]',
                md: 'sm:max-h-[min(24rem,calc(100dvh-2rem))]',
                lg: 'sm:max-h-[min(40rem,calc(100dvh-2rem))]',
                xl: 'sm:max-h-[min(48rem,calc(100dvh-2rem))]',
                xxl: 'sm:max-h-[min(56rem,calc(100dvh-2rem))]',
            };
            const vertical = this.position === 'top' || this.position === 'bottom';
            const classes = ['leading-normal', 'w-[calc(100vw-2rem)]'];

            if (vertical) {
                classes.push('inset-x-4', 'mx-auto', 'h-auto', 'max-h-[calc(100dvh-2rem)]', 'max-w-4xl');
                classes.push(this.position === 'top' ? 'top-4 bottom-auto' : 'bottom-4 top-auto');

                if (heights[this.size]) {
                    classes.push(heights[this.size]);
                }
            } else {
                classes.push('top-4', 'bottom-4', 'h-[calc(100dvh-2rem)]');
                classes.push(this.position === 'end' ? 'end-4 start-auto' : 'start-4 end-auto');

                if (widths[this.size]) {
                    classes.push(widths[this.size]);
                }
            }

            return classes.join(' ');
        },
    };
}

export function openDrawer(ref) {
    window.dispatchEvent(new CustomEvent(`open-drawer-${ref}`));
}

export function closeAllDrawers() {
    window.dispatchEvent(new CustomEvent('close-all-drawers'));
}

/**
 * Page scripts and markup open and close drawers globally.
 */
if (typeof window !== 'undefined') {
    window.openDrawer = openDrawer;
    window.closeAllDrawers = closeAllDrawers;
}

export const descriptor = defineComponent('drawer', drawer);
