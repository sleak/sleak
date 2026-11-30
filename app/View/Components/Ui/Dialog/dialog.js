import { defineComponent } from '@core/components/registry.js';

export function dialog() {
    return {
        open: false,
        size: 'md',
        confirmation: false,
        resolveCallback: null,

        init() {
            if (this.$el.dataset.size) {
                this.size = this.$el.dataset.size;
            }

            if (this.$el.dataset.confirmation === 'true') {
                this.confirmation = true;
            }

            const ref = this.$el.dataset.ref;

            if (ref) {
                this._openDialog = (event) => {
                    if (this.confirmation && event.detail && event.detail.resolve) {
                        this.resolveCallback = event.detail.resolve;
                    }

                    this.open = true;
                };

                window.addEventListener(`open-dialog-${ref}`, this._openDialog);
                this.$el.addEventListener(`open-dialog-${ref}`, this._openDialog);
            }

            this.$watch('open', (isOpen) => {
                const backdrop = this.$refs.backdrop;

                if (!isOpen || this.$el.dataset.autofocus === 'false' || !backdrop) {
                    return;
                }

                setTimeout(() => {
                    if (this.open) {
                        backdrop.focus();
                    }
                }, 100);
            });
        },

        destroy() {
            const ref = this.$el.dataset.ref;

            if (ref && this._openDialog) {
                window.removeEventListener(`open-dialog-${ref}`, this._openDialog);
                this.$el.removeEventListener(`open-dialog-${ref}`, this._openDialog);
            }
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

        get containerClasses() {
            const widths = {
                xs: 'sm:max-w-xs',
                sm: 'sm:max-w-sm',
                md: 'sm:max-w-lg',
                lg: 'sm:max-w-4xl',
                xl: 'sm:max-w-6xl',
                xxl: 'sm:max-w-7xl',
            };

            return `w-[calc(100vw-2rem)] ${widths[this.size] || widths.md}`;
        },
    };
}

export function openDialog(ref) {
    window.dispatchEvent(new CustomEvent(`open-dialog-${ref}`));
}

export function confirmDialog(ref) {
    return new Promise((resolve) => {
        window.dispatchEvent(new CustomEvent(`open-dialog-${ref}`, {
            detail: { resolve },
        }));
    });
}

/**
 * Page scripts and markup (panel links, x-on handlers) call these globally.
 */
if (typeof window !== 'undefined') {
    window.openDialog = openDialog;
    window.confirmDialog = confirmDialog;
}

export const descriptor = defineComponent('dialog', dialog);
