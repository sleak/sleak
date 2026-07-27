/**
 * Register Sprout's editor icon resolver in the parent editor window.
 *
 * Must not be imported from editor-iframe.js / editorPreview.js — those run in
 * the canvas iframe without the `wp` global.
 */
import { createElement } from '@wordpress/element';
import { Icon } from '@gutenberg/utilities/icons.jsx';

export function registerSproutIconResolver() {
    if (typeof window.sprout?.registerIconResolver !== 'function') {
        return;
    }

    window.sprout.registerIconResolver(({ name, className }) => {
        if (! name) {
            return null;
        }

        return createElement(Icon, {
            name,
            className: className || 'size-full',
            'aria-hidden': true,
        });
    });
}
