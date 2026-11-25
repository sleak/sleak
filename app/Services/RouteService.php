<?php

namespace App\Services;

use App\Integrations\PolylangPro\Polylang;
use Illuminate\Support\Facades\Route;

class RouteService
{
    /**
     * Get the translated URL for the current route in the target language.
     *
     * @param string $targetLanguage Target language code (e.g., 'sv', 'en')
     * @return string|null Translated URL or null if no translation exists
     */
    public function getCurrentRouteTranslatedUrl(string $targetLanguage): ?string
    {
        $currentRoute = Route::current();
        
        if (!$currentRoute) {
            return null;
        }

        $routeName = $currentRoute->getName();
        
        if (!$routeName) {
            return null;
        }

        return $this->getTranslatedRouteUrl($routeName, $targetLanguage);
    }

    /**
     * Get the translated URL for a specific route name in the target language.
     *
     * @param string $routeName Current route name
     * @param string $targetLanguage Target language code (e.g., 'sv', 'en')
     * @param array $parameters Route parameters (optional, will use current route parameters if not provided)
     * @return string|null Translated URL or null if no translation exists
     */
    public function getTranslatedRouteUrl(string $routeName, string $targetLanguage, array $parameters = []): ?string
    {
        $routeMappings = config('route-meta', []);

        // Find the route mapping group that contains the current route name
        $mappingGroup = null;
        foreach ($routeMappings as $groupName => $mappings) {
            if (isset($mappings['sv']) && $mappings['sv'] === $routeName) {
                $mappingGroup = $mappings;
                break;
            }
            if (isset($mappings['en']) && $mappings['en'] === $routeName) {
                $mappingGroup = $mappings;
                break;
            }
        }

        // If no mapping found, return null
        if (!$mappingGroup || !isset($mappingGroup[$targetLanguage])) {
            return null;
        }

        $translatedRouteName = $mappingGroup[$targetLanguage];

        // If target route is the same as current route, return null (no translation needed)
        if ($translatedRouteName === $routeName) {
            return null;
        }

        // Get route parameters from current route if not provided
        if (empty($parameters)) {
            $currentRoute = Route::current();
            
            if ($currentRoute) {
                $parameters = $currentRoute->parameters();
            }
        }

        // Generate the translated route URL
        try {
            return route($translatedRouteName, $parameters);
        } catch (\Exception $e) {
            // Route doesn't exist or parameters don't match
            return null;
        }
    }

    /**
     * Get route name from config for a route group and language.
     *
     * @param string $group Route group name (e.g., 'favorites')
     * @param string|null $language Language code (e.g., 'sv', 'en'). If null, uses current language
     * @return string|null Route name or null if not found
     */
    public function getRouteName(string $group, ?string $language = null): ?string
    {
        $routeMappings = config('route-meta', []);

        if (!isset($routeMappings[$group])) {
            return null;
        }

        $mappings = $routeMappings[$group];

        // If language not provided, use current language
        if ($language === null) {
            $language = Polylang::language();
        }

        if (! isset($mappings[$language])) {
            $fallback = isset($mappings['en']) ? 'en' : array_key_first(array_diff_key($mappings, ['seo' => true]));
            $language = is_string($fallback) ? $fallback : null;
        }

        return is_string($language) ? ($mappings[$language] ?? null) : null;
    }

    /**
     * Get the current route's group name.
     *
     * @return string|null Route group name or null if not found
     */
    public function getCurrentRouteGroup(): ?string
    {
        $currentRoute = Route::current();
        
        if (!$currentRoute) {
            return null;
        }

        $routeName = $currentRoute->getName();
        
        if (!$routeName) {
            return null;
        }

        $routeMappings = config('route-meta', []);

        // Find which group contains this route name
        foreach ($routeMappings as $groupName => $mappings) {
            if (isset($mappings['sv']) && $mappings['sv'] === $routeName) {
                return $groupName;
            }
            if (isset($mappings['en']) && $mappings['en'] === $routeName) {
                return $groupName;
            }
        }

        return null;
    }

    /**
     * Get SEO data for a route group and language.
     *
     * @param string|null $routeGroup Route group name. If null, uses current route group
     * @param string|null $language Language code. If null, uses current language
     * @return array|null SEO data array or null if not found
     */
    public function getSeoData(?string $routeGroup = null, ?string $language = null): ?array
    {
        if ($routeGroup === null) {
            $routeGroup = $this->getCurrentRouteGroup();
        }

        if (!$routeGroup) {
            return null;
        }

        $routeMappings = config('route-meta', []);

        if (!isset($routeMappings[$routeGroup]['seo'])) {
            return null;
        }

        $seoData = $routeMappings[$routeGroup]['seo'];

        // If language not provided, use current language
        if ($language === null) {
            $language = Polylang::language();
        }

        if (! isset($seoData[$language])) {
            $fallback = isset($seoData['en']) ? 'en' : array_key_first($seoData);
            $language = is_string($fallback) ? $fallback : null;
        }

        if (! is_string($language)) {
            return null;
        }

        return $seoData[$language] ?? null;
    }

    /**
     * Get page title for a route group and language.
     *
     * @param string|null $routeGroup Route group name. If null, uses current route group
     * @param string|null $language Language code. If null, uses current language
     * @return string|null Page title or null if not found
     */
    public function getTitle(?string $routeGroup = null, ?string $language = null): ?string
    {
        $seoData = $this->getSeoData($routeGroup, $language);

        if (!isset($seoData['title'])) {
            return null;
        }

        // Translate the title string (translation happens at runtime, not config load time)
        return function_exists('__') ? __($seoData['title'], 'sleak') : $seoData['title'];
    }

    /**
     * Get meta description for a route group and language.
     *
     * @param string|null $routeGroup Route group name. If null, uses current route group
     * @param string|null $language Language code. If null, uses current language
     * @return string|null Meta description or null if not found
     */
    public function getDescription(?string $routeGroup = null, ?string $language = null): ?string
    {
        $seoData = $this->getSeoData($routeGroup, $language);

        if (!isset($seoData['description'])) {
            return null;
        }

        // Translate the description string (translation happens at runtime, not config load time)
        return function_exists('__') ? __($seoData['description'], 'sleak') : $seoData['description'];
    }

    /**
     * Get meta tags array for a route group and language.
     *
     * @param string|null $routeGroup Route group name. If null, uses current route group
     * @param string|null $language Language code. If null, uses current language
     * @return array Meta tags array (empty array if not found)
     */
    public function getMetaTags(?string $routeGroup = null, ?string $language = null): array
    {
        $seoData = $this->getSeoData($routeGroup, $language);

        return $seoData['meta'] ?? [];
    }
}
