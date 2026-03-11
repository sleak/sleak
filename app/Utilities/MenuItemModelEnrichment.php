<?php

namespace App\Utilities;

use App\Taxonomies\Category;
use App\Taxonomies\Tag;
use App\PostTypes\Page;

/**
 * Service for enriching menu items with icon and color from their associated models.
 * 
 * This service extracts icon and color from taxonomy terms or post types
 * that are linked to menu items. It only sets values if they don't already exist,
 * ensuring ACF overrides take precedence.
 */
class MenuItemModelEnrichment
{
    /**
     * Recursively enrich menu items with icon and color from their models.
     * 
     * @param array $menuItems Menu items array (will be modified)
     * @return array
     */
    public static function enrichRecursive(&$menuItems): array
    {
        if (!is_array($menuItems)) {
            return $menuItems;
        }

        foreach ($menuItems as &$item) {
            if (is_array($item)) {
                static::enrichRecursive($item);
            } elseif (is_object($item)) {
                static::enrich($item);

                // Process children recursively
                if (property_exists($item, 'children') && is_array($item->children)) {
                    static::enrichRecursive($item->children);
                }
            }
        }

        return $menuItems;
    }

    /**
     * Enrich a single menu item with icon and color from its model.
     * Only sets values if they don't already exist.
     * 
     * @param object $menuItem Menu item object (will be modified)
     * @return void
     */
    public static function enrich(object $menuItem): void
    {
        // Get object type and ID
        $objectType = $menuItem->object ?? null;
        $objectId = $menuItem->object_id ?? $menuItem->objectId ?? null;
        $menuItemType = $menuItem->type ?? null;

        if (!$objectType || !$objectId) {
            return;
        }

        // Resolve to model
        $model = static::resolveModel($objectType, $objectId, $menuItemType);

        if (!$model) {
            return;
        }

        // Extract icon if model has icon() method and menu item doesn't have icon
        if (!isset($menuItem->icon) || empty($menuItem->icon)) {
            if (method_exists($model, 'icon')) {
                /** @var mixed $icon */
                $icon = call_user_func([$model, 'icon']);
                if ($icon !== null && $icon !== '') {
                    $menuItem->icon = (string) $icon;
                }
            }
        }

        // Extract color if model has color() method and menu item doesn't have color
        if (!isset($menuItem->color) || empty($menuItem->color)) {
            if (method_exists($model, 'color')) {
                /** @var mixed $color */
                $color = call_user_func([$model, 'color']);
                if ($color !== null && $color !== '') {
                    $menuItem->color = (string) $color;
                }
            }
        }
    }

    /**
     * Resolve object type and ID to a model instance.
     * 
     * @param string $objectType Object type (taxonomy slug or post type)
     * @param int $objectId Object ID (term ID or post ID)
     * @return object|null Model instance or null
     */
    protected static function resolveModel(string $objectType, int $objectId, string $menuItemType): ?object
    {
        // Handle WordPress built-in category taxonomy
        if ($objectType === 'category') {
            return Category::find($objectId);
        }

        // Handle WordPress built-in post_tag taxonomy
        if ($objectType === 'post_tag') {
            return Tag::find($objectId);
        }

        if ($objectType === 'page') {
            return Page::find(id: $objectId, withFields: true, withMeta: true, withContent: false);
        }

        return null;
    }
}
