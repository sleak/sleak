import { defineComponent } from '@core/alpine/registry.js';
/**
 * Accordion component for Alpine.js
 */
export function accordion(options = {}) {
    return {
        accordionId: null,
        single: options.single ?? false,
        items: {},

        init(id) {
            this.accordionId = id;

            if (this.$el.dataset.single) {
                this.single = this.$el.dataset.single === 'true';
            }
        },

        registerItem(id, defaultOpen = false) {
            if (!id) {
                return;
            }

            if (!Object.prototype.hasOwnProperty.call(this.items, id)) {
                this.items[id] = { open: false };
            }

            if (this.single && defaultOpen) {
                this.closeAll();
            }

            this.items[id].open = defaultOpen;
        },

        toggle(id) {
            if (!Object.prototype.hasOwnProperty.call(this.items, id)) {
                return;
            }

            if (this.single) {
                const willOpen = !this.items[id].open;
                this.closeAll();
                this.items[id].open = willOpen;
            } else {
                this.items[id].open = !this.items[id].open;
            }
        },

        isOpen(id) {
            if (!Object.prototype.hasOwnProperty.call(this.items, id)) {
                return false;
            }

            return !!this.items[id].open;
        },

        closeAll() {
            Object.keys(this.items).forEach((key) => {
                this.items[key].open = false;
            });
        },
    };
}



export const descriptor = defineComponent('accordion', accordion);
