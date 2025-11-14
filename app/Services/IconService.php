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
     * Load all icons from the factory.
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

                    $markup = $this->getIconMarkup($identifier);

                    if (! $markup) {
                        continue;
                    }

                    $iconData = [
                        'name' => $identifier,
                        'label' => $this->formatIconLabel($identifier),
                        'svg' => $markup,
                        'set' => $set,
                    ];

                    $icons[] = $iconData;
                    $group['icons'][] = $iconData;

                    $groups[$groupId] = $group;
                }
            }
        }

        $this->icons = $icons;
        $this->iconGroups = array_values(array_map(function ($group) {
            $group['icons'] = array_values($group['icons']);

            return $group;
        }, array_values($groups)));
    }

    /**
     * Get all icons as a flat array.
     *
     * @return array
     */
    public function getAllIcons(): array
    {
        $this->loadIcons();

        return $this->icons ?? [];
    }

    /**
     * Get icons grouped by set.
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
     * @return array|null
     */
    public function getIcon(string $identifier): ?array
    {
        $icons = $this->getAllIcons();

        foreach ($icons as $icon) {
            if ($icon['name'] === $identifier) {
                return $icon;
            }
        }

        return null;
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

        if ($set === 'heroicons') {
            return __('Hero icons', 'sleak');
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

        $label = preg_replace('/^heroicon-[a-z]-/i', '', $label);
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

