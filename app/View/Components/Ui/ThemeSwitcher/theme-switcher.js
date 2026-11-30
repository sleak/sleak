import { defineComponent } from '@core/components/registry.js';
/**
 * Theme Switcher component for Alpine.js
 * Handles theme switching and view transitions
 */
export function themeSwitcher() {
    return {
        currentTheme: 'auto',
        
        init() {
            // Initialize from existing ThemeManager
            this.currentTheme = window.themeManager?.getCurrentTheme() || 'auto';
            
            // Listen for theme changes from ThemeManager
            document.addEventListener('themeChanged', (e) => {
                this.currentTheme = e.detail.theme;
            });
        },
        
        cycleTheme() {
            // Cycle through themes: light → dark → auto → light
            let nextTheme;
            switch (this.currentTheme) {
                case 'light':
                    nextTheme = 'dark';
                    break;
                case 'dark':
                    nextTheme = 'auto';
                    break;
                default: // auto
                    nextTheme = 'light';
                    break;
            }
            
            this.setTheme(nextTheme);
        },
        
        setTheme(theme) {
            this.currentTheme = theme;
            
            const updateTheme = () => {
                // Use the existing ThemeManager
                if (window.themeManager) {
                    window.themeManager.setTheme(theme);
                }
                
                // Dispatch event for other components
                document.dispatchEvent(new CustomEvent('themeChanged', {
                    detail: { theme }
                }));
            };
            
            // Check if View Transitions API is supported
            if (!document.startViewTransition) {
                updateTheme();
                return;
            }

            // Use View Transitions API for smooth theme change
            document.startViewTransition(updateTheme);
        },
        
        getButtonTitle() {
            const { __ } = wp.i18n;
            
            const titles = {
                'light': __('Light theme', 'sleak'),
                'dark': __('Dark theme', 'sleak'),
                'auto': __('Auto theme', 'sleak')
            };

            return titles[this.currentTheme];
        },
        
        getButtonAriaLabel() {
            const { __ } = wp.i18n;
            
            const labels = {
                'light': __('Switch to dark theme', 'sleak'),
                'dark': __('Switch to auto theme', 'sleak'),
                'auto': __('Switch to light theme', 'sleak')
            };

            return labels[this.currentTheme];
        }
    }
}

export const descriptor = defineComponent('themeSwitcher', themeSwitcher);
