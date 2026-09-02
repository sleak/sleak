/**
 * Editor iframe script
 *
 * Loaded inside the block editor's iframed canvas (WordPress 7.1+).
 * Waits for the canvas body before Alpine / sprite / preview init.
 */
import {
    whenCanvasBodyReady,
    initBlockPreview,
    observeBlockPreviewUpdates,
} from '@gutenberg/editorPreview.js';

whenCanvasBodyReady(() => {
    initBlockPreview();
    observeBlockPreviewUpdates();
});
