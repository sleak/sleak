/**
 * Editor parent-window script
 *
 * Registers Gutenberg blocks, filters, and the Parity icon resolver.
 * Canvas preview (Alpine, sprite, carousels) runs in editor-iframe.js.
 */
import.meta.glob('./gutenberg/blocks/**/index.js', { eager: true });
import.meta.glob('./gutenberg/filters/**/*.jsx', { eager: true });
import domReady from '@wordpress/dom-ready';
import { registerParityIconResolver } from '@gutenberg/parityIconResolver.js';

domReady(() => {
    registerParityIconResolver();
});
