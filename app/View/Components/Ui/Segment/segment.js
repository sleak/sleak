import { defineComponent } from '@core/components/registry.js';
/**
 * Segmented control: active option, keyboard, and delayed navigation for links.
 * The sliding pill is positioned by resources/js/core/pill.js from aria-pressed
 * or aria-current, so options can have different widths.
 */
export function segment(options = {}) {
    return {
        activeIndex: Number(options.activeIndex) || 0,
        count: Math.max(1, Number(options.count) || 1),
        transitionMs: Number(options.transitionMs) || 200,

        isActive(index) {
            return this.activeIndex === index;
        },

        select(index, href, event) {
            if (index === this.activeIndex) {
                return;
            }

            if (href) {
                event.preventDefault();
                this.activeIndex = index;
                const url = href;
                const ms = this.transitionMs;
                window.setTimeout(() => {
                    window.location.href = url;
                }, ms);
            } else {
                this.activeIndex = index;
            }
        },

        /**
         * Delegated from <nav>: resolves focused segment via data-segment-index so arrow
         * navigation works reliably (avoids string index bugs from inline handlers).
         */
        onSegmentKeydown(event) {
            const raw = event.target;
            const target = raw && raw.nodeType === Node.TEXT_NODE ? raw.parentElement : raw;
            const control = target && typeof target.closest === 'function'
                ? target.closest('[data-segment-index]')
                : null;

            if (!control || !this.$el.contains(control)) {
                return;
            }

            const index = parseInt(control.getAttribute('data-segment-index') || '', 10);
            if (Number.isNaN(index)) {
                return;
            }

            let nextIndex = null;

            switch (event.key) {
                case 'ArrowRight':
                case 'ArrowDown':
                    nextIndex = index < this.count - 1 ? index + 1 : 0;
                    break;
                case 'ArrowLeft':
                case 'ArrowUp':
                    nextIndex = index > 0 ? index - 1 : this.count - 1;
                    break;
                case 'Home':
                    nextIndex = 0;
                    break;
                case 'End':
                    nextIndex = this.count - 1;
                    break;
                default:
                    return;
            }

            event.preventDefault();
            const next = this.$el.querySelector(`[data-segment-index="${nextIndex}"]`);

            if (next && next.tagName === 'BUTTON') {
                this.activeIndex = nextIndex;
            }

            if (next && typeof next.focus === 'function') {
                next.focus();
            }
        },
    };
}

export const descriptor = defineComponent('segment', segment);
