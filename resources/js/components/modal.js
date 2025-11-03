/**
 * Modal component for Alpine.js
 */
export function modal() {
    return {
        open: false,
        size: 'md',

        init() {
            // Set initial values from props if provided via data attributes
            if (this.$el.dataset.size) {
                this.size = this.$el.dataset.size;
            }

            // Listen for custom open events if the component has a ref
            if (this.$el.dataset.ref) {
                const ref = this.$el.dataset.ref;
                
                // Listen for window custom events
                window.addEventListener(`open-modal-${ref}`, () => {
                    this.open = true;
                });
                
                // Listen for Alpine $dispatch events
                this.$el.addEventListener(`open-modal-${ref}`, () => {
                    this.open = true;
                });
            }

            // Handle escape key to close modal and focus management
            this.$watch('open', (value) => {
                if (value) {
                    const backdrop = this.$el.querySelector('[role="dialog"]');

                    if (backdrop) {
                        backdrop.focus();
                    }
                }
            });
        },

        // Size to max-width mapping
        get sizeWidthClasses() {
            return {
                'xs': 'sm:max-w-xs',
                'sm': 'sm:max-w-sm',
                'md': 'sm:max-w-lg',
                'lg': 'sm:max-w-xl',
                'xl': 'sm:max-w-2xl',
            };
        },

        // Container classes based on size
        get containerClasses() {
            const classes = {};
            
            classes['w-[calc(100vw-2rem)]'] = true;

            if (this.sizeWidthClasses[this.size]) {
                classes[this.sizeWidthClasses[this.size]] = true;
            }
            
            return classes;
        },
    }
}

/**
 * Helper function to open a modal by ref
 * Usage: openModal('my-modal')
 */
export function openModal(ref) {
    window.dispatchEvent(new CustomEvent(`open-modal-${ref}`));
}

