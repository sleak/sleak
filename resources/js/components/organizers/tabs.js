import { defineComponent } from '@core/alpine/registry.js';
/**
 * Tabs component for Alpine.js
 * WCAG 2.1 compliant with keyboard navigation (Arrow keys, Home, End)
 * Uses @alpinejs/focus for focus management
 */
export function tabs(options = {}) {
    return {
        active: options.initial ?? null,
        tabIds: options.tabIds ?? [],

        init() {
            if (this.tabIds.length && !this.active) {
                this.active = this.tabIds[0];
            }
        },

        select(id) {
            this.active = id;
        },

        isActive(id) {
            return this.active === id;
        },

        handleKeydown(event) {
            const currentIndex = this.tabIds.indexOf(this.active);
            let nextIndex = currentIndex;

            switch (event.key) {
                case 'ArrowRight':
                case 'ArrowDown':
                    event.preventDefault();
                    event.stopPropagation();
                    nextIndex = currentIndex < this.tabIds.length - 1 ? currentIndex + 1 : 0;
                    break;
                case 'ArrowLeft':
                case 'ArrowUp':
                    event.preventDefault();
                    event.stopPropagation();
                    nextIndex = currentIndex > 0 ? currentIndex - 1 : this.tabIds.length - 1;
                    break;
                case 'Home':
                    event.preventDefault();
                    event.stopPropagation();
                    nextIndex = 0;
                    break;
                case 'End':
                    event.preventDefault();
                    event.stopPropagation();
                    nextIndex = this.tabIds.length - 1;
                    break;
                default:
                    return;
            }

            this.select(this.tabIds[nextIndex]);

            this.$nextTick(() => {
                const tabButton = this.$el.querySelector(`#tab-${this.tabIds[nextIndex]}`);
                if (tabButton) {
                    tabButton.focus();
                }
            });
        },
    };
}

export const descriptor = defineComponent('tabs', tabs);
