import { defineComponent } from '@core/components/registry.js';

// Button order: light, system, dark. The pill slides to the index.
const THEMES = ['light', 'auto', 'dark'];

// Matches the pill's duration-300 transition.
const GLIDE_MS = 300;

/**
 * Theme switcher: light, system (auto), and dark. The pill slides to `index`.
 * The theme itself lives in window.themeManager.
 */
export function themeSwitcher() {
    return {
        currentTheme: 'auto',

        init() {
            this.currentTheme = window.themeManager?.getCurrentTheme() || 'auto';

            this._onThemeChanged = (event) => {
                this.currentTheme = event.detail.theme;
            };

            document.addEventListener('themeChanged', this._onThemeChanged);
        },

        destroy() {
            document.removeEventListener('themeChanged', this._onThemeChanged);
            window.clearTimeout(this._pendingTheme);
        },

        /**
         * Position of the active theme, for the sliding pill.
         */
        get index() {
            return Math.max(0, THEMES.indexOf(this.currentTheme));
        },

        /**
         * Slide the pill first, then swap the theme. A View Transition shows
         * snapshots while it cross-fades, which would freeze a pill that is
         * still moving, so the cross-fade starts once the pill has landed.
         */
        setTheme(theme) {
            if (theme === this.currentTheme) {
                return;
            }

            this.currentTheme = theme;

            const updateTheme = () => {
                window.themeManager?.setTheme(theme);

                document.dispatchEvent(new CustomEvent('themeChanged', {
                    detail: { theme },
                }));
            };

            const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

            if (reducedMotion || !document.startViewTransition) {
                updateTheme();

                return;
            }

            window.clearTimeout(this._pendingTheme);
            this._pendingTheme = window.setTimeout(() => {
                const transition = document.startViewTransition(updateTheme);

                // A newer transition skips this one, which rejects `ready`. The
                // theme is still applied by updateTheme, so there is nothing to handle.
                transition.ready.catch(() => {});
            }, GLIDE_MS);
        },
    };
}

export const descriptor = defineComponent('themeSwitcher', themeSwitcher);
