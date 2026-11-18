import { defineComponent } from '@core/alpine/registry.js';
/**
 * Offcanvas component for Alpine.js
 */
export function offcanvas() {
    return {
        open: false,
        
        // 'start', 'end', 'top', 'bottom'
        position: 'end',
        
        // 'xs', 'sm', 'md', 'lg', 'xl'
        size: 'md',

        init() {
            // Set initial values from props if provided via data attributes
            if (this.$el.dataset.position) {
                this.position = this.$el.dataset.position;
            }

            if (this.$el.dataset.size) {
                this.size = this.$el.dataset.size;
            }

            // Listen for custom open events if the component has a ref
            if (this.$el.dataset.ref) {
                const ref = this.$el.dataset.ref;
                
                // Listen for window custom events
                window.addEventListener(`open-offcanvas-${ref}`, () => {
                    this.open = true;
                });
                
                // Listen for Alpine $dispatch events
                this.$el.addEventListener(`open-offcanvas-${ref}`, () => {
                    this.open = true;
                });
            }

            // Listen for close-all event
            window.addEventListener('close-all-offcanvases', () => {
                this.open = false;
            });

            // Watch for open state changes to manage focus for screen readers
            this.$watch('open', (isOpen) => {
                const ref = this.$el.dataset.ref;
                
                if (ref) {
                    window.dispatchEvent(
                        new CustomEvent('offcanvas-state-changed', {
                            detail: { ref, open: isOpen },
                        })
                    );
                }
                
                const offcanvasContent = this.$refs.offcanvasContent;
                const searchInput = offcanvasContent?.querySelector('input[type="search"]');
                const autofocus = this.$el.dataset.autofocus !== 'false';

                if (isOpen && autofocus) {
                    setTimeout(() => {
                        if (!this.open) {
                            return;
                        }

                        if (searchInput) {
                            searchInput.focus();
                        } else if (offcanvasContent) {
                            // Focus the dialog container so screen reader announces the aria-labelledby (title) first
                            offcanvasContent.focus();
                        }
                    }, 100);
                } else if (!isOpen && searchInput) {
                    searchInput.blur();
                }
            });
        },

        // Set transition classes based on position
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
                Object.entries(classes).map(([key, value]) => [key, value.join(' ')])
            );
        },

        // Size to max-width mapping (for horizontal positions)
        get sizeWidthClasses() {
            return {
                'xs': 'sm:max-w-xs',
                'sm': 'sm:max-w-sm',
                'md': 'sm:max-w-md',
                'lg': 'sm:max-w-lg',
                'xl': 'sm:max-w-xl',
            };
        },

        // Size to max-height mapping (for vertical positions)
        get sizeHeightClasses() {
            return {
                'xs': 'sm:max-h-64',
                'sm': 'sm:max-h-80',
                'md': 'sm:max-h-96',
                'lg': 'sm:max-h-[32rem]',
                'xl': 'sm:max-h-[40rem]',
            };
        },

        // Container classes based on position and size
        get containerClasses() {
            const isVertical = this.position === 'top' || this.position === 'bottom';
            const classes = {};

            classes['leading-normal'] = true;
            classes['w-[calc(100vw-2rem)]'] = true;
            classes['h-[calc(100dvh-2rem)]'] = true;
            
            if (isVertical) {
                classes['left-1/2'] = true;
                classes['-translate-x-1/2'] = true;
                classes['max-w-4xl'] = true;

                if (this.position === 'top') {
                    classes['top-4'] = true;
                } else {
                    classes['bottom-4'] = true;
                }

                if (this.sizeHeightClasses[this.size]) {
                    classes[this.sizeHeightClasses[this.size]] = true;
                }
            } else {
                classes['top-4'] = true;
                classes['bottom-4'] = true;

                if (this.position === 'end') {
                    classes['end-4'] = true;
                } else {
                    classes['start-4'] = true;
                }

                if (this.sizeWidthClasses[this.size]) {
                    classes[this.sizeWidthClasses[this.size]] = true;
                }
            }
            
            return classes;
        },
    }
}

/**
 * Helper function to open an offcanvas by ref
 * Usage: openOffcanvas('offcanvas-menu')
 */
export function openOffcanvas(ref) {
    window.dispatchEvent(new CustomEvent(`open-offcanvas-${ref}`));
}

/**
 * Helper function to close all offcanvases
 * Usage: closeAllOffcanvases()
 */
export function closeAllOffcanvases() {
    window.dispatchEvent(new CustomEvent('close-all-offcanvases'));
}

export const descriptor = defineComponent('offcanvas', offcanvas);
