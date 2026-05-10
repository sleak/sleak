<?php

namespace App\Integrations\PolylangPro;

/**
 * Polylang registers the pll_blocks script (language switcher blocks) with `wp-editor`
 * as a dependency. WordPress core forbids loading `wp-editor` together with
 * `wp-edit-widgets` / `wp-customize-widgets` (widgets block UI since 5.8).
 *
 * This surfaced more visibly after Polylang 3.8.x together with themes/plugins that
 * also enqueue block-editor packages on admin screens.
 *
 * @link https://core.trac.wordpress.org/ticket/53569
 */
class WidgetBlockEditorScriptDeps
{
    public function register(): void
    {
        if (! function_exists('add_action')) {
            return;
        }

        add_action('enqueue_block_editor_assets', [$this, 'stripWpEditorFromPolylangBlocks'], -99999);
    }

    public function stripWpEditorFromPolylangBlocks(): void
    {
        if (! wp_script_is('wp-edit-widgets', 'enqueued') && ! wp_script_is('wp-customize-widgets', 'enqueued')) {
            return;
        }

        global $wp_scripts;

        if (! isset($wp_scripts->registered['pll_blocks'])) {
            return;
        }

        $handle = $wp_scripts->registered['pll_blocks'];

        if (! is_array($handle->deps)) {
            return;
        }

        $handle->deps = array_values(array_diff($handle->deps, ['wp-editor']));
    }
}
