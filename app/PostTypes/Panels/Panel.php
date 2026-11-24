<?php

namespace App\PostTypes\Panels;

use Illuminate\Support\Facades\Cache;
use Sleak\Query\PostEntity;

class Panel extends PostEntity
{
    /**
     * Per-request cache of rendered panel HTML keyed by post ID.
     *
     * @var array<int, string>
     */
    protected static array $renderedContentCache = [];

    /**
     * Alpine data-ref for this panel.
     */
    public function dataRef(): string
    {
        return 'panel-' . $this->id;
    }

    /**
     * Whether this panel is published.
     */
    public function isPublished(): bool
    {
        return ($this->status ?? '') === 'publish';
    }

    /**
     * Dialog or drawer. Anything else is a dialog.
     */
    public function presentation(): string
    {
        $value = (string) get_post_meta((int) $this->id, 'presentation', true);

        return $value === 'drawer' ? 'drawer' : 'dialog';
    }

    /**
     * Large, extra large, or huge. Anything else is large.
     */
    public function size(): string
    {
        $value = (string) get_post_meta((int) $this->id, 'size', true);

        return in_array($value, ['lg', 'xl', 'xxl'], true) ? $value : 'lg';
    }

    /**
     * Drawer edge. Anything else is end.
     */
    public function position(): string
    {
        $value = (string) get_post_meta((int) $this->id, 'position', true);

        return in_array($value, ['start', 'end', 'top', 'bottom'], true) ? $value : 'end';
    }

    /**
     * Block-rendered panel body HTML, cached for one week.
     */
    public function renderedContent(): string
    {
        $id = (int) $this->id;

        if (array_key_exists($id, static::$renderedContentCache)) {
            return static::$renderedContentCache[$id];
        }

        $post = get_post($id);

        if (! $post) {
            return static::$renderedContentCache[$id] = '';
        }

        $html = Cache::remember(
            static::contentCacheKey($id),
            now()->addWeek(),
            static function () use ($post): string {
                return (string) apply_filters('the_content', $post->post_content);
            }
        );

        return static::$renderedContentCache[$id] = $html;
    }

    /**
     * Panel ids referenced inside this panel's content, excluding itself.
     *
     * Parsed from HTML so a cache hit still reports nested panels.
     *
     * @return list<int>
     */
    public function relatedIds(): array
    {
        $html = $this->renderedContent();

        if ($html === '') {
            return [];
        }

        preg_match_all("/open(?:Dialog|Drawer)\\('panel-(\\d+)'\\)/", $html, $matches);

        $self = (int) $this->id;
        $ids = [];

        foreach ($matches[1] ?? [] as $id) {
            $id = (int) $id;

            if ($id > 0 && $id !== $self) {
                $ids[$id] = $id;
            }
        }

        return array_values($ids);
    }

    /**
     * Drop the request and Laravel cache after a panel save.
     */
    public static function flushContentCache(int $id): void
    {
        unset(static::$renderedContentCache[$id]);

        Cache::forget(static::contentCacheKey($id));
    }

    /**
     * Find a published panel without hydrating block content.
     */
    public static function findPublished(int $id): ?static
    {
        if ($id <= 0) {
            return null;
        }

        $panel = static::find($id, withFields: true, withMeta: false, withContent: false);

        if (! $panel || ! $panel->isPublished()) {
            return null;
        }

        return $panel;
    }

    protected static function contentCacheKey(int $id): string
    {
        return "panels.html.{$id}";
    }
}
