import { defineComponent } from '@core/components/registry.js';
/**
 * Dropdown component for Alpine.js
 */
export function dropdown() {
    return {
        isOpen: false,
        openedWithKeyboard: false,

        toggle() {
            this.isOpen = !this.isOpen;
            if (!this.isOpen) {
                this.openedWithKeyboard = false;
            }
        },

        openWithKeyboard() {
            this.openedWithKeyboard = true;
            this.isOpen = true;
            this.$nextTick(() => {
                if (this.$refs.menu) {
                    this.$focus.within(this.$refs.menu).first();
                }
            });
        },

        close() {
            this.isOpen = false;
            this.openedWithKeyboard = false;
        },
    };
}


export const descriptor = defineComponent('dropdown', dropdown);
