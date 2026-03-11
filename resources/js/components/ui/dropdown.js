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
        },

        close() {
            this.isOpen = false;
            this.openedWithKeyboard = false;
        },
    };
}

