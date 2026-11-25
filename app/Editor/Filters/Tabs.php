<?php

namespace App\Editor\Filters;

/**
 * Filter for sleak/tabs block: injects tab metadata from inner blocks
 * into block attributes for rendering.
 */
class Tabs
{
    public function __construct()
    {
        if (function_exists('add_filter')) {
            add_filter('render_block_data', [$this, 'injectData'], 10, 2);
        }
    }

    /**
     * Inject tab metadata from inner blocks into sleak/tabs block attributes.
     *
     * @param array $parsed_block The parsed block data.
     * @param \WP_Block $source_block The source block instance.
     * @return array
     */
    public function injectData(array $parsed_block, $source_block): array
    {
        if (($parsed_block['blockName'] ?? '') !== 'sleak/tabs') {
            return $parsed_block;
        }

        $tabs = [];
        $index = 0;
        foreach ($parsed_block['innerBlocks'] ?? [] as $innerKey => $inner) {
            if (($inner['blockName'] ?? '') === 'sleak/tab-item') {
                $attrs = $inner['attrs'] ?? [];
                $id = $attrs['id'] ?? '';
                $label = $attrs['label'] ?? '';
                $index++;
                $resolvedId = $id ?: ($label ? sanitize_title($label) : 'tab-' . $index);
                $resolvedLabel = $label ?: ($id ?: sprintf(__('Tab %d', 'sleak'), $index));
                $parsed_block['innerBlocks'][$innerKey]['attrs']['id'] = $resolvedId;
                $parsed_block['innerBlocks'][$innerKey]['attrs']['label'] = $resolvedLabel;
                $tabs[] = [
                    'id' => $resolvedId,
                    'label' => $resolvedLabel,
                ];
            }
        }

        $parsed_block['attrs'] = $parsed_block['attrs'] ?? [];
        $parsed_block['attrs']['_tabsArray'] = $tabs;

        return $parsed_block;
    }
}
