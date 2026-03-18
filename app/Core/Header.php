<?php

namespace App\Core;

use App\Utilities\PostFactory;

class Header
{
    /**
     * Cached header top content to avoid running the filter twice.
     *
     * @var string|null
     */
    protected $headerTopContentCache = null;

    /**
     * Initialize the header settings resolver.
     */
    public function __construct()
    {
        if (! function_exists('add_filter') || ! function_exists('add_action')) {
            return;
        }

        // Register resolver on filter with priority 5 (early, but allows overrides)
        add_filter('sleak/header/settings', [$this, 'resolve'], 5, 2);
        add_action('get_header', [$this, 'removeAdminBarBump']);
    }

    /**
     * Remove WordPress default admin bar margin-top so our layout controls spacing.
     *
     * @return void
     */
    public function removeAdminBarBump(): void
    {
        if (! function_exists('remove_action')) {
            return;
        }

        remove_action('wp_head', '_admin_bar_bump_cb');

        if (function_exists('wp_enqueue_admin_bar_bump_styles')) {
            remove_action('wp_head', 'wp_enqueue_admin_bar_bump_styles');
        }
    }

    /**
     * Get header top content from filter (cached per request).
     *
     * @return string
     */
    public function getHeaderTopContent(): string
    {
        if ($this->headerTopContentCache === null) {
            $this->headerTopContentCache = apply_filters('sleak/header/top', '');
        }

        return $this->headerTopContentCache;
    }

    /**
     * Check if header top section has any content to display.
     *
     * @return bool
     */
    public function hasHeaderTopContent(): bool
    {
        return ! empty($this->getHeaderTopContent()) || is_admin_bar_showing();
    }

    /**
     * Resolve header settings for the current request.
     *
     * Priority order:
     * 1. ACF-based Page model methods (if available)
     * 2. Config file defaults (for non-pages or fallback)
     * 3. Filter hook (allows external overrides)
     *
     * @param array $settings      Existing settings (can be empty)
     * @param mixed $queriedObject Queried object (WP_Post, WP_Term, etc. or null)
     * @return array
     */
    public function resolve(array $settings, $queriedObject): array
    {
        // Start with base defaults
        $settings = array_merge([
            'type'  => 'solid',
            'theme' => 'default',
            'color' => 'none',
        ], $settings);

        // Priority 1: ACF-based Page model methods (if queried object is a post/page)
        if (is_page()) {
            $page = null;
            if ($queriedObject instanceof \WP_Post) {
                $page = PostFactory::make($queriedObject);
            }

            if ($page && is_object($page) && method_exists($page, 'headerType')) {
                /** @var \App\PostTypes\Page $page */
                $type = $page->headerType();
                if ($type !== '') {
                    $settings['type'] = $type;
                }
            }

            // Check for headerTheme method
            if ($page && is_object($page) && method_exists($page, 'headerTheme')) {
                /** @var \App\PostTypes\Page $page */
                $theme = $page->headerTheme();
                if ($theme !== '') {
                    $settings['theme'] = $theme;
                }
            }

            // Check for headerColor method
            if ($page && is_object($page) && method_exists($page, 'headerColor')) {
                /** @var \App\PostTypes\Page $page */
                $color = $page->headerColor();
                if ($color !== '' && $color !== 'none') {
                    $settings['color'] = $color;
                }
            }
        }

        // Priority 2: Config file defaults (for non-pages or fallback)
        $settings = $this->applyConfigDefaults($settings);

        // Normalize and validate values
        $settings['type']  = in_array($settings['type'] ?? '', ['solid', 'transparent'], true) 
            ? $settings['type'] 
            : 'solid';
        $settings['theme'] = in_array($settings['theme'] ?? '', ['default', 'dark'], true) 
            ? $settings['theme'] 
            : 'default';
        $settings['color'] = $settings['color'] ?? 'none';

        return $settings;
    }

    /**
     * Apply config file defaults based on current template context.
     *
     * @param array $settings Current settings
     * @return array Modified settings
     */
    protected function applyConfigDefaults(array $settings): array
    {
        $config = config('header-settings', []);

        if (empty($config)) {
            return $settings;
        }

        $queriedObject = get_queried_object();

        // Helper to check if a value is still at its default
        $isDefault = function (string $key, string $value): bool {
            if ($key === 'type') {
                return $value === 'solid';
            }
            if ($key === 'theme') {
                return $value === 'default';
            }
            if ($key === 'color') {
                return $value === 'none';
            }
            return false;
        };

        // Check queried object type to determine template context
        if (is_home()) {
            // Home/blog posts page - handle separately from archives
            if (isset($config['home'])) {
                foreach ($config['home'] as $key => $value) {
                    if (! isset($settings[$key]) || $isDefault($key, $settings[$key])) {
                        $settings[$key] = $value;
                    }
                }
            }
        } elseif ($queriedObject instanceof \WP_Term) {
            // Taxonomy archive page
            $taxonomy = $queriedObject->taxonomy ?? null;
            if ($taxonomy && isset($config['taxonomies'][$taxonomy])) {
                foreach ($config['taxonomies'][$taxonomy] as $key => $value) {
                    if (! isset($settings[$key]) || $isDefault($key, $settings[$key])) {
                        $settings[$key] = $value;
                    }
                }
            }
        } elseif ($queriedObject instanceof \WP_Post) {
            // Single post/page
            $postType = $queriedObject->post_type ?? null;
            if ($postType && isset($config['post_types'][$postType])) {
                foreach ($config['post_types'][$postType] as $key => $value) {
                    if (! isset($settings[$key]) || $isDefault($key, $settings[$key])) {
                        $settings[$key] = $value;
                    }
                }
            }
        } elseif (is_archive() && ! is_tax() && ! is_category() && ! is_tag()) {
            // Post type archive (no specific queried object)
            $postType = get_post_type();
            if ($postType && isset($config['archives'][$postType])) {
                foreach ($config['archives'][$postType] as $key => $value) {
                    if (! isset($settings[$key]) || $isDefault($key, $settings[$key])) {
                        $settings[$key] = $value;
                    }
                }
            }
        }

        return $settings;
    }
}

