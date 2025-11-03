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

            // Handle escape key to close offcanvas
            this.$watch('open', (value) => {
                if (value) {
                    // Focus the backdrop when opened for keyboard accessibility
                    const backdrop = this.$el.querySelector('[role="dialog"]');
                    
                    if (backdrop) {
                        backdrop.focus();
                    }
                }
            });
        },

        // Set transition classes based on position
        get transitionClasses() {
            const self = this;
            const isVertical = self.position === 'top' || self.position === 'bottom';
            return {
                'x-transition:enter-start'() {
                    if (self.position === 'start') {
                        return '-translate-x-[calc(100%+1rem)] rtl:translate-x-[calc(100%+1rem)]';
                    } else if (self.position === 'end') {
                        return 'translate-x-[calc(100%+1rem)] rtl:-translate-x-[calc(100%+1rem)]';
                    } else if (self.position === 'top') {
                        // For vertical positions, preserve centering and add Y translation
                        return '-translate-x-1/2 -translate-y-[calc(100%+1rem)]';
                    } else if (self.position === 'bottom') {
                        // For vertical positions, preserve centering and add Y translation
                        return '-translate-x-1/2 translate-y-[calc(100%+1rem)]';
                    }
                },
                'x-transition:enter-end'() {
                    if (isVertical) {
                        // For vertical positions, preserve -translate-x-1/2 for centering
                        return '-translate-x-1/2 translate-y-0';
                    } else {
                        return 'translate-x-0 translate-y-0';
                    }
                },
                'x-transition:leave-start'() {
                    if (isVertical) {
                        // For vertical positions, preserve -translate-x-1/2 for centering
                        return '-translate-x-1/2 translate-y-0';
                    } else {
                        return 'translate-x-0 translate-y-0';
                    }
                },
                'x-transition:leave-end'() {
                    if (self.position === 'start') {
                        return '-translate-x-[calc(100%+1rem)] rtl:translate-x-[calc(100%+1rem)]';
                    } else if (self.position === 'end') {
                        return 'translate-x-[calc(100%+1rem)] rtl:-translate-x-[calc(100%+1rem)]';
                    } else if (self.position === 'top') {
                        // For vertical positions, preserve centering and add Y translation
                        return '-translate-x-1/2 -translate-y-[calc(100%+1rem)]';
                    } else if (self.position === 'bottom') {
                        // For vertical positions, preserve centering and add Y translation
                        return '-translate-x-1/2 translate-y-[calc(100%+1rem)]';
                    }
                },
            };
        },

        // Custom easing function for bouncy animation
        get easingFunction() {
            return 'linear(0, 0.002 0.5%, 0.007 1%, 0.016 1.5%, 0.028 2%, 0.063 3.1%, 0.117 4.4%, 0.166 5.4%, 0.231 6.6%, 0.498 11.2%, 0.614 13.3%, 0.675 14.5%, 0.727 15.6%, 0.775 16.7%, 0.819 17.8%, 0.859 18.9%, 0.894 20%, 0.926 21.1%, 0.955 22.3%, 0.981 23.5%, 1.002 24.7%, 1.019 25.9%, 1.034 27.2%, 1.047 28.8%, 1.056 30.4%, 1.061 32.2%, 1.062 34.1%, 1.059 36%, 1.054 38.2%, 1.025 46.6%, 1.013 50.6%, 1.005 54.6%, 1 58.7%, 0.997 62.8%, 0.996 67.6%, 1)';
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
 * Usage: openOffcanvas('mobile-menu')
 */
export function openOffcanvas(ref) {
    window.dispatchEvent(new CustomEvent(`open-offcanvas-${ref}`));
}

