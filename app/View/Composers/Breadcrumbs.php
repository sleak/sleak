<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use Illuminate\Support\Facades\Route;

class Breadcrumbs extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    public function with(): array
    {
        return [
            'breadcrumbs' => $this->buildBreadcrumbs()
        ];
    }

    /**
     * Build breadcrumbs by merging from different sources.
     * 
     * @return array
     */
    public function buildBreadcrumbs(): array
    {
        if ($this->view->getName() === '404') {
            return [];
        }

        $currentRoute = Route::currentRouteName();
        $routeBreadcrumbs = $this->getRouteBreadcrumbs($currentRoute);
        
        // If no route breadcrumbs and we're on homepage route, skip
        if (empty($routeBreadcrumbs) && ($currentRoute === 'homepage' || $currentRoute === null)) {
            return [];
        }

        $breadcrumbs = [
            [
                'label' => __('Home', 'sleak'),
                'url' => home_url('/'),
                'icon' => 'heroicon-o-home',
                'current' => false,
            ]
        ];
        
        $breadcrumbs = array_merge($breadcrumbs, $routeBreadcrumbs);

        return $breadcrumbs;
    }

    /**
     * Get breadcrumbs for specific routes.
     * 
     * @param string|null $routeName
     * @return array
     */
    private function getRouteBreadcrumbs(?string $routeName): array
    {
        if (!$routeName) {
            return [];
        }

        // Laravel routes
        switch ($routeName) {
            case 'styleguide':
                return $this->getStyleguideBreadcrumbs();
            default:
                return $this->getWordPressBreadcrumbs();
        }
    }

    /**
     * Get breadcrumbs for WordPress single posts.
     * 
     * @return array
     */
    private function getWordPressBreadcrumbs(): array
    {
        $post = get_queried_object(); // @phpstan-ignore-line
        $post_type = get_post_type($post); // @phpstan-ignore-line

        $breadcrumbs = [];

        // Add post type breadcrumb
        switch ($post_type) {
            case 'post':
                $breadcrumbs[] = [
                    'label' => __('Posts', 'sleak'),
                    'url' => get_post_type_archive_link($post_type),
                    'icon' => 'heroicon-o-newspaper',
                    'current' => false,
                ];
                break;
        }

        // Add current post
        $breadcrumbs[] = [
            'label' => get_the_title($post), // @phpstan-ignore-line
            'url' => get_permalink($post), // @phpstan-ignore-line
            'icon' => null,
            'current' => true,
        ];

        return $breadcrumbs;
    }

    /**
     * Get breadcrumbs for styleguide.
     * 
     * @return array
     */
    private function getStyleguideBreadcrumbs(): array
    {
        return [
            [
                'label' => __('Style Guide', 'sleak'),
                'url' => route('styleguide'),
                'icon' => 'heroicon-o-paint-brush',
                'current' => true,
            ]
        ];
    }
}
