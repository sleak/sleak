<?php

namespace App\Blocks;

use App\Services\IconService;

class EditorConfig
{
    protected const LEGACY_COMPONENTS = [
        'accordion',
        'accordion-item',
        'tabs',
        'tab-item',
        'buttons',
    ];

    public function __construct(
        protected IconService $iconService,
    ) {}

    /**
     * Build window.sleak payload for the block editor.
     *
     * @param bool $withIconSvg Include SVG markup for all icons. Use true for iframe (no wp/React).
     * @return array<string, mixed>
     */
    public function build(bool $withIconSvg = false): array
    {
        $components = [];

        foreach (self::LEGACY_COMPONENTS as $key) {
            $components[$key] = config("components.{$key}", []);
        }

        $config = [
            'components' => $components,
            'icons' => $withIconSvg
                ? $this->iconService->getAllIconsWithSvg()
                : $this->iconService->getAllIcons(),
            'iconAjaxUrl' => admin_url('admin-ajax.php'),
            'iconAjaxNonce' => wp_create_nonce('icon_ajax'),
        ];

        return apply_filters('sleak/editor/config', $config);
    }
}
