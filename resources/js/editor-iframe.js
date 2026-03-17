/**
 * Editor iframe script
 *
 * Loaded inside the block editor's iframed canvas (block API v3+).
 * Uses shared init from editorPreview.js.
 */
import { initBlockPreview, observeBlockPreviewUpdates } from '@gutenberg/editorPreview.js';

initBlockPreview();
observeBlockPreviewUpdates();
