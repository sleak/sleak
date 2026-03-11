<?php

namespace App\Core;

use App\Services\RouteService;

class RouteSeo
{
    /**
     * Initialize route SEO functionality.
     *
     * @return void
     */
    public function __construct()
    {
        if (!function_exists('add_action')) {
            return;
        }

        add_filter('pre_get_document_title', [$this, 'setDocumentTitle'], 10);
        add_action('wp_head', [$this, 'outputMetaTags'], 1);
    }

    /**
     * Set document title for custom routes.
     *
     * @param string $title Default title
     * @return string Modified title
     */
    public function setDocumentTitle(string $title): string
    {
        if (!function_exists('app')) {
            return $title;
        }

        try {
            $routeService = app(RouteService::class);
            $routeGroup = $routeService->getCurrentRouteGroup();
            
            if ($routeGroup) {
                $seoTitle = $routeService->getTitle($routeGroup);

                if ($seoTitle) {
                    return $this->formatTitle($seoTitle);
                }
            }
        } catch (\Exception $e) {
            // Silently fail and return default title
        }
        
        return $title;
    }

    /**
     * Output SEO meta tags for custom routes.
     *
     * @return void
     */
    public function outputMetaTags(): void
    {
        if (!function_exists('app')) {
            return;
        }

        try {
            $routeService = app(RouteService::class);
            $routeGroup = $routeService->getCurrentRouteGroup();
            
            if (!$routeGroup) {
                return;
            }

            $description = $routeService->getDescription($routeGroup);
            $title = $routeService->getTitle($routeGroup);
            $currentUrl = request()->url();

            // Format title with site name prefix
            $formattedTitle = $title ? $this->formatTitle($title) : null;

            // Meta description
            if ($description) {
                echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            }

            // Open Graph tags
            if ($formattedTitle) {
                echo '<meta property="og:title" content="' . esc_attr($formattedTitle) . '">' . "\n";
            }
            
            if ($description) {
                echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
            }
            
            echo '<meta property="og:url" content="' . esc_url($currentUrl) . '">' . "\n";
            echo '<meta property="og:type" content="website">' . "\n";

            // Twitter Card tags
            if ($formattedTitle) {
                echo '<meta name="twitter:title" content="' . esc_attr($formattedTitle) . '">' . "\n";
            }
            
            if ($description) {
                echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
            }

            // Canonical URL
            echo '<link rel="canonical" href="' . esc_url($currentUrl) . '">' . "\n";

            // Additional meta tags from config
            $metaTags = $routeService->getMetaTags($routeGroup);
            foreach ($metaTags as $key => $value) {
                // Handle key-value structure: 'robots' => 'noindex, nofollow'
                if (is_string($key) && is_string($value)) {
                    // Check if it's a property (og:*, twitter:*) or a name attribute
                    if (strpos($key, 'og:') === 0 || strpos($key, 'twitter:') === 0) {
                        echo '<meta property="' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
                    } else {
                        echo '<meta name="' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
                    }
                }
                // Handle array structure: ['name' => 'robots', 'content' => 'noindex']
                elseif (is_array($value) && isset($value['name']) && isset($value['content'])) {
                    echo '<meta name="' . esc_attr($value['name']) . '" content="' . esc_attr($value['content']) . '">' . "\n";
                } elseif (is_array($value) && isset($value['property']) && isset($value['content'])) {
                    echo '<meta property="' . esc_attr($value['property']) . '" content="' . esc_attr($value['content']) . '">' . "\n";
                }
            }
        } catch (\Exception $e) {
            // Silently fail
        }
    }

    /**
     * Format title with site name prefix.
     *
     * @param string $title Page title
     * @return string Formatted title with site name
     */
    protected function formatTitle(string $title): string
    {
        $siteName = get_bloginfo('name', 'display');
        
        if (empty($siteName)) {
            return $title;
        }

        return $siteName . ' - ' . $title;
    }
}
