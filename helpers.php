<?php

use App\Services\RouteService;
use App\View\EntryResolver;

if (! function_exists('route_name')) {
    /**
     * Get route name from config for a route group and language.
     *
     * @param  string  $group  Route group name (e.g., 'favorites', 'search', 'shared-favorites')
     * @param  string|null  $language  Language code (e.g., 'sv', 'en'). If null, uses current language
     * @return string|null Route name or null if not found
     */
    function route_name(string $group, ?string $language = null): ?string
    {
        if (! function_exists('app')) {
            return null;
        }

        try {
            $routeService = app(RouteService::class);

            return $routeService->getRouteName($group, $language);
        } catch (Exception $e) {
            return null;
        }
    }
}

if (! function_exists('entry_views')) {
    /**
     * Ordered partials for a post entry variant.
     *
     * @return list<string>
     */
    function entry_views(?string $postType = null, string $variant = 'default'): array
    {
        return EntryResolver::views($postType, $variant);
    }
}

if (! function_exists('single_views')) {
    /**
     * Ordered partials for a single entry.
     *
     * @return list<string>
     */
    function single_views(?string $postType = null): array
    {
        return EntryResolver::single($postType);
    }
}
