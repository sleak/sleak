<?php

namespace App\Admin;

use App\Services\IconService;
use WP_Error;

class IconAjax
{
    /**
     * The icon service instance.
     *
     * @var IconService
     */
    protected IconService $iconService;

    /**
     * Create a new IconAjax instance.
     *
     * @param IconService $iconService
     */
    public function __construct(IconService $iconService)
    {
        $this->iconService = $iconService;
    }

    /**
     * Register AJAX handlers.
     *
     * @return void
     */
    public function register(): void
    {
        if (! function_exists('add_action')) {
            return;
        }

        add_action('wp_ajax_get_icon_svg', [$this, 'getIconSvg']);
        add_action('wp_ajax_get_icons_svg', [$this, 'getIconsSvg']);
    }

    /**
     * Get SVG markup for a single icon.
     *
     * @return void
     */
    public function getIconSvg(): void
    {
        check_ajax_referer('icon_ajax', 'nonce');

        $identifier = sanitize_text_field($_POST['identifier'] ?? '');

        if (empty($identifier)) {
            wp_send_json_error(['message' => __('Icon identifier is required.', 'sleak')]);
            return;
        }

        $icon = $this->iconService->getIcon($identifier, true);

        if (! $icon || ! isset($icon['svg'])) {
            wp_send_json_error(['message' => __('Icon not found.', 'sleak')]);
            return;
        }

        wp_send_json_success([
            'identifier' => $identifier,
            'svg' => $icon['svg'],
        ]);
    }

    /**
     * Get SVG markup for multiple icons.
     *
     * @return void
     */
    public function getIconsSvg(): void
    {
        check_ajax_referer('icon_ajax', 'nonce');

        $identifiers = $_POST['identifiers'] ?? [];

        if (empty($identifiers) || ! is_array($identifiers)) {
            wp_send_json_error(['message' => __('Icon identifiers are required.', 'sleak')]);
            return;
        }

        // Sanitize identifiers
        $identifiers = array_map('sanitize_text_field', $identifiers);
        $identifiers = array_filter($identifiers);

        if (empty($identifiers)) {
            wp_send_json_error(['message' => __('No valid icon identifiers provided.', 'sleak')]);
            return;
        }

        // Limit batch size to prevent memory issues
        if (count($identifiers) > 100) {
            wp_send_json_error(['message' => __('Too many icons requested. Maximum 100 icons per request.', 'sleak')]);
            return;
        }

        $svgs = $this->iconService->getIconsSvg($identifiers);

        wp_send_json_success([
            'svgs' => $svgs,
        ]);
    }
}
