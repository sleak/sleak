<?php

namespace App\PostTypes\Panels\Support;

use App\PostTypes\Panels\Panel;

final class Link
{
    /**
     * Turn a published panel link into a button and register its shell.
     */
    public static function apply(object $component): ?Panel
    {
        $panel = static::target($component->link ?? null);

        if (! $panel) {
            return null;
        }

        static::clearUrl($component);
        static::markTrigger($component, $panel);
        $component->element = 'button';

        if (property_exists($component, 'type') && ($component->type === false || $component->type === null || $component->type === '')) {
            $component->type = 'button';
        }

        return $panel;
    }

    /**
     * Published panel for a link object, array, or numeric id.
     * Missing and unpublished panels register nothing.
     */
    public static function target(mixed $link): ?Panel
    {
        $panel = Panel::findPublished(static::id($link));

        if (! $panel) {
            return null;
        }

        Registry::register((int) $panel->id);

        return $panel;
    }

    /**
     * Alpine click that opens this panel.
     */
    public static function triggerAttribute(Panel $panel): string
    {
        return '@click="' . static::expression($panel) . '" aria-haspopup="dialog" aria-controls="' . esc_attr($panel->dataRef()) . '"';
    }

    /**
     * openDialog or openDrawer expression for a published panel.
     */
    public static function clickExpression(mixed $value): ?string
    {
        $panel = static::target($value);

        if (! $panel) {
            return null;
        }

        return static::expression($panel);
    }

    private static function expression(Panel $panel): string
    {
        $fn = $panel->presentation() === 'drawer' ? 'openDrawer' : 'openDialog';

        return $fn . "('" . $panel->dataRef() . "')";
    }

    public static function id(mixed $link): int
    {
        if (is_object($link) && isset($link->panel)) {
            return (int) $link->panel;
        }

        if (is_array($link) && isset($link['panel'])) {
            return (int) $link['panel'];
        }

        if (is_numeric($link)) {
            return (int) $link;
        }

        return 0;
    }

    private static function markTrigger(object $component, Panel $panel): void
    {
        $link = $component->link ?? null;

        if (is_object($link)) {
            $link->ariaHaspopup = 'dialog';
            $link->ariaControls = $panel->dataRef();

            return;
        }

        if (is_array($link)) {
            $link['ariaHaspopup'] = 'dialog';
            $link['ariaControls'] = $panel->dataRef();
            $component->link = $link;
        }
    }

    private static function clearUrl(object $component): void
    {
        $link = $component->link ?? null;

        if (is_object($link)) {
            $link->href = false;
            $link->url = false;

            return;
        }

        if (is_array($link)) {
            $link['href'] = false;
            $link['url'] = false;
            $component->link = $link;
        }
    }
}
