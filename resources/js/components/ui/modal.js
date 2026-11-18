import { defineComponent } from '@core/alpine/registry.js';
/**
 * Modal component for Alpine.js
 */
export function modal() {
    return {
        open: false,
        size: 'md',
        confirmation: false,
        resolveCallback: null,

        init() {
            // Set initial values from props if provided via data attributes
            if (this.$el.dataset.size) {
                this.size = this.$el.dataset.size;
            }

            if (this.$el.dataset.confirmation === 'true') {
                this.confirmation = true;
            }

            // Listen for custom open events if the component has a ref
            if (this.$el.dataset.ref) {
                const ref = this.$el.dataset.ref;
                
                // Listen for window custom events
                window.addEventListener(`open-modal-${ref}`, (event) => {
                    // If confirmation mode, expect a promise resolver
                    if (this.confirmation && event.detail && event.detail.resolve) {
                        this.resolveCallback = event.detail.resolve;
                    }

                    this.open = true;
                });
                
                // Listen for Alpine $dispatch events
                this.$el.addEventListener(`open-modal-${ref}`, (event) => {
                    // If confirmation mode, expect a promise resolver
                    if (this.confirmation && event.detail && event.detail.resolve) {
                        this.resolveCallback = event.detail.resolve;
                    }
                    
                    this.open = true;
                });
            }

            // Watch for open state changes to focus the dialog for screen readers
            this.$watch('open', (isOpen) => {
                const modalContent = this.$refs.backdrop;
                const autofocus = this.$el.dataset.autofocus !== 'false';

                if (isOpen && autofocus && modalContent) {
                    setTimeout(() => {
                        if (!this.open) {
                            return;
                        }
                        modalContent.focus();
                    }, 100);
                }
            });
        },

        handleAccept() {
            if (this.confirmation && this.resolveCallback) {
                this.resolveCallback(true);
            }

            this.open = false;
            this.resolveCallback = null;
        },

        handleReject() {
            if (this.confirmation && this.resolveCallback) {
                this.resolveCallback(false);
            }

            this.open = false;
            this.resolveCallback = null;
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

/**
 * Helper function to open a confirmation modal by ref
 * Returns a Promise that resolves to true if accepted, false if rejected
 * Usage: confirmModal('my-modal').then(accepted => { ... })
 */
export function confirmModal(ref) {
    return new Promise((resolve) => {
        window.dispatchEvent(new CustomEvent(`open-modal-${ref}`, {
            detail: { resolve }
        }));
    });
}


export const descriptor = defineComponent('modal', modal);
