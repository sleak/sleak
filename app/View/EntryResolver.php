<?php

namespace App\View;

class EntryResolver
{
    /**
     * Ordered Blade view names for a post entry.
     *
     * A non-default variant looks for the type-specific variant, then a
     * shared variant, then the type default, then the global default.
     *
     * @return list<string>
     */
    public static function views(?string $postType = null, string $variant = 'default'): array
    {
        if ($postType === null && function_exists('get_post_type')) {
            $postType = get_post_type() ?: null;
        }

        $views = [];

        if ($variant !== 'default' && $postType) {
            $views[] = "partials.post-types.content-{$postType}-{$variant}";
        }

        if ($variant !== 'default') {
            $views[] = "partials.post-types.content-{$variant}";
        }

        if ($postType) {
            $views[] = "partials.post-types.content-{$postType}";
        }

        $views[] = 'partials.post-types.content';

        return $views;
    }
}
