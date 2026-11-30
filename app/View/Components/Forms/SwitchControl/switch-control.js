import { defineComponent } from '@core/components/registry.js';

const REST = 32;
const STRETCH = 40;
const INSET = 2;

function reducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function switchControl() {
    return {
        holding: false,
        animation: null,

        init() {
            this.place(false, true);

            this.$root.addEventListener('change', (event) => {
                if (event.target !== this.input() || this.holding) {
                    return;
                }

                this.place(false, false);
            });
        },

        destroy() {
            this.animation?.stop();
            this.animation = null;
        },

        input() {
            return this.$root.querySelector('input');
        },

        thumb() {
            return this.$root.querySelector('[data-switch-thumb]');
        },

        track() {
            return this.$root.querySelector('[data-switch-track]');
        },

        on() {
            return Boolean(this.input()?.checked);
        },

        metrics(stretched) {
            const width = stretched ? STRETCH : REST;
            const limit = (this.track()?.clientWidth || 56) - INSET;

            if (stretched && this.on()) {
                return { x: limit - width, width };
            }

            if (stretched) {
                return { x: INSET, width };
            }

            return {
                x: this.on() ? limit - REST : INSET,
                width: REST,
            };
        },

        pin(thumb) {
            thumb.style.left = '0px';
            thumb.style.right = 'auto';
        },

        place(stretched, immediate) {
            const thumb = this.thumb();

            if (!thumb) {
                return;
            }

            const next = this.metrics(stretched);

            this.animation?.stop();
            this.animation = null;
            this.pin(thumb);

            if (immediate || reducedMotion()) {
                thumb.style.width = `${next.width}px`;
                thumb.style.transform = `translateX(${next.x}px)`;

                return;
            }

            import('motion').then(({ animate }) => {
                const current = this.thumb();

                if (!current) {
                    return;
                }

                this.pin(current);
                this.animation?.stop();
                this.animation = animate(current, { width: next.width, x: next.x }, {
                    type: 'spring',
                    bounce: stretched ? 0 : 0.18,
                    duration: stretched ? 0.28 : 0.45,
                });
            });
        },

        press(event) {
            const input = this.input();

            if (!input || input.disabled || this.holding) {
                return;
            }

            if (event?.button !== undefined && event.button !== 0) {
                return;
            }

            this.holding = true;
            this.place(true, false);
        },

        release() {
            if (!this.holding) {
                return;
            }

            this.holding = false;

            requestAnimationFrame(() => {
                this.place(false, false);
            });
        },
    };
}

export const descriptor = defineComponent('switchControl', switchControl);
