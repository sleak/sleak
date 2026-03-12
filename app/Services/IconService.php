<?php

namespace App\Services;

use BladeUI\Icons\Factory as IconFactory;
use BladeUI\Icons\IconsManifest;

class IconService
{
    /**
     * Cached array of all icons.
     *
     * @var array|null
     */
    protected ?array $icons = null;

    /**
     * Cached array of icons grouped by set.
     *
     * @var array|null
     */
    protected ?array $iconGroups = null;

    /**
     * The icon factory instance.
     *
     * @var IconFactory|null
     */
    protected ?IconFactory $factory = null;

    /**
     * The icons manifest instance.
     *
     * @var IconsManifest|null
     */
    protected ?IconsManifest $manifest = null;

    /**
     * Initialize the icon factory and manifest.
     *
     * @return void
     */
    protected function initialize(): void
    {
        if ($this->factory !== null) {
            return;
        }

        if (! function_exists('app')) {
            return;
        }

        try {
            $this->factory = app(IconFactory::class);
            $this->manifest = app(IconsManifest::class);
        } catch (\Throwable $exception) {
            // Icon factory not available
            return;
        }
    }

    /**
     * Load all icons from the factory (metadata only, no SVG markup).
     *
     * @return void
     */
    protected function loadIcons(): void
    {
        if ($this->icons !== null) {
            return;
        }

        $this->initialize();

        if (! $this->factory || ! $this->manifest) {
            $this->icons = [];
            $this->iconGroups = [];
            return;
        }

        $icons = [];
        $groups = [];

        $sets = $this->factory->all();

        if (empty($sets)) {
            $this->icons = [];
            $this->iconGroups = [];
            return;
        }

        // Use cached manifest - this is lightweight and uses the cache from wp acorn icons:cache
        $manifestIcons = $this->manifest->getManifest($sets);

        foreach ($manifestIcons as $set => $paths) {
            $prefix = $sets[$set]['prefix'] ?? null;

            foreach ($paths as $iconsInPath) {
                foreach ($iconsInPath as $icon) {
                    $identifier = $this->formatIconIdentifier($icon, $prefix, $set);

                    [$groupId, $groupLabel] = $this->determineGroup($set, $icon);

                    if (! $groupId) {
                        continue;
                    }

                    $group = $groups[$groupId] ?? [
                        'id' => $groupId,
                        'label' => $groupLabel,
                        'prefix' => $prefix,
                        'icons' => [],
                    ];

                    // Store only metadata, not SVG markup (loads on-demand)
                    $iconData = [
                        'name' => $identifier,
                        'label' => $this->formatIconLabel($identifier),
                        'set' => $set,
                    ];

                    $icons[] = $iconData;
                    $group['icons'][] = $iconData;

                    $groups[$groupId] = $group;
                }
            }
        }

        $this->icons = $icons;
        $sortedGroups = array_values(array_map(function ($group) {
            $group['icons'] = array_values($group['icons']);

            return $group;
        }, array_values($groups)));

        // Place custom icons (icons, default) last among available icon sets
        usort($sortedGroups, function ($a, $b) {
            $aIsCustom = in_array($a['id'], ['icons', 'default'], true);
            $bIsCustom = in_array($b['id'], ['icons', 'default'], true);

            if ($aIsCustom && ! $bIsCustom) {
                return 1;
            }

            if (! $aIsCustom && $bIsCustom) {
                return -1;
            }
            
            return 0;
        });

        $this->iconGroups = $sortedGroups;
    }

    /**
     * Get all icons as a flat array (metadata only, no SVG markup).
     *
     * @return array
     */
    public function getAllIcons(): array
    {
        $this->loadIcons();

        return $this->icons ?? [];
    }

    /**
     * Get icons grouped by set (metadata only, no SVG markup).
     *
     * @return array
     */
    public function getIconsByGroup(): array
    {
        $this->loadIcons();

        return $this->iconGroups ?? [];
    }

    /**
     * Get a single icon by identifier.
     *
     * @param string $identifier
     * @param bool $withSvg Whether to include SVG markup (loads on-demand)
     * @return array|null
     */
    public function getIcon(string $identifier, bool $withSvg = false): ?array
    {
        $icons = $this->getAllIcons();

        foreach ($icons as $icon) {
            if ($icon['name'] === $identifier) {
                $iconData = $icon;

                if ($withSvg) {
                    $iconData['svg'] = $this->getIconMarkup($identifier);
                }

                return $iconData;
            }
        }

        return null;
    }

    /**
     * Get SVG markup for multiple icons at once (batch loading).
     *
     * @param array $identifiers Array of icon identifiers
     * @return array Associative array of identifier => SVG markup
     */
    public function getIconsSvg(array $identifiers): array
    {
        $this->initialize();

        if (! $this->factory) {
            return [];
        }

        $result = [];

        foreach ($identifiers as $identifier) {
            $markup = $this->getIconMarkup($identifier);
            if ($markup) {
                $result[$identifier] = $markup;
            }
        }

        return $result;
    }

    /**
     * Get all icons with SVG markup (use sparingly, loads all SVGs into memory).
     *
     * @return array
     */
    public function getAllIconsWithSvg(): array
    {
        $icons = $this->getAllIcons();

        return array_map(function ($icon) {
            $icon['svg'] = $this->getIconMarkup($icon['name']);
            return $icon;
        }, $icons);
    }

    /**
     * Format icon identifier.
     *
     * @param string $icon
     * @param string|null $prefix
     * @param string $set
     * @return string
     */
    protected function formatIconIdentifier(string $icon, ?string $prefix, string $set): string
    {
        if ($set !== 'default' && $prefix) {
            return sprintf('%s-%s', $prefix, $icon);
        }

        return $icon;
    }

    /**
     * Format set label.
     *
     * @param string $set
     * @return string
     */
    protected function formatSetLabel(string $set): string
    {
        if ($set === 'default' || $set === 'icons') {
            return __('Custom Icons', 'sleak');
        }

        $label = str_replace(['-', '_'], ' ', $set);

        return ucwords($label);
    }

    /**
     * Format icon label for human-readable display.
     *
     * @param string $identifier
     * @return string
     */
    protected function formatIconLabel(string $identifier): string
    {
        $label = $identifier;

        if (strpos($label, '.') !== false) {
            $label = substr($label, strpos($label, '.') + 1);
        }

        $label = str_replace(['.', '-', '_'], ' ', $label);

        return ucwords($label);
    }

    /**
     * Determine group ID and label for an icon.
     *
     * @param string $set
     * @param string $icon
     * @return array{0: string|null, 1: string|null}
     */
    protected function determineGroup(string $set, string $icon): array
    {
        if ($set === 'default') {
            if (str_starts_with($icon, 'icons.')) {
                return ['icons', $this->formatSetLabel('icons')];
            }

            return [null, null];
        }

        return [$set, $this->formatSetLabel($set)];
    }

    /**
     * Get SVG markup for an icon identifier.
     *
     * @param string $identifier
     * @return string|null
     */
    protected function getIconMarkup(string $identifier): ?string
    {
        if (! $this->factory) {
            $this->initialize();
        }

        if (! $this->factory) {
            return null;
        }

        try {
            return $this->factory->svg($identifier)->toHtml();
        } catch (\Throwable $exception) {
            return null;
        }
    }
}
