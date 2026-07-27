/**
 * Editor parent-window script
 *
 * Registers Gutenberg blocks, filters, and initializes the icon sprite.
 * Block preview init runs here for non-iframe mode (any v2 block present).
 * When all blocks are v3, editor-iframe.js runs inside the canvas instead.
 */
import.meta.glob('./gutenberg/blocks/**/index.js', { eager: true });
import.meta.glob('./gutenberg/filters/**/*.jsx', { eager: true });
import domReady from '@wordpress/dom-ready';
import { initBlockPreview, observeBlockPreviewUpdates } from '@gutenberg/editorPreview.js';
import { registerParityIconResolver } from '@gutenberg/parityIconResolver.js';

domReady(() => {
    registerParityIconResolver();
    initBlockPreview();
    observeBlockPreviewUpdates();
});
