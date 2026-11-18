/**
 * Editor parent-window script
 *
 * Registers Gutenberg blocks, filters, and the Parity icon resolver.
 * Canvas preview (Alpine, sprite, carousels) runs in editor-iframe.js.
 */
import 'virtual:sleak/gutenberg';
import domReady from '@wordpress/dom-ready';
import { registerParityIconResolver } from '@gutenberg/parityIconResolver.js';

domReady(() => {
    registerParityIconResolver();
});
