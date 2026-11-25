<?php

namespace App\View\Chrome;

use Sleak\Query\PostEntity;
use App\PostTypes\Page;
use App\PostTypes\Post;
use App\Taxonomies\Category;
use Sleak\Query\PostFactory;
use Illuminate\Support\Facades\View;

class Breadcrumbs
{
    /**
     * Initialize breadcrumbs and share with all views.
     */
    public function __construct()
    {
        if (is_admin()) {
            return;
        }

        if (! function_exists('add_action')) {
            return;
        }

        // Share breadcrumbs after WordPress init to avoid translation loading errors
        add_action('wp', [$this, 'shareBreadcrumbs']);
    }

    /**
     * Share breadcrumbs with all views.
     * Called on 'init' hook to ensure translations are loaded.
     */
    public function shareBreadcrumbs(): void
    {
        View::share('breadcrumbs', $this->breadcrumbs());
    }

    /**
     * Build breadcrumbs by merging from different sources.
     */
    public function breadcrumbs(): array
    {
        if (is_404() || is_front_page()) {
            return [];
        }

        $routeBreadcrumbs = $this->getWordPressBreadcrumbs();

        $breadcrumbs = [
            [
                'label' => __('Home', 'sleak'),
                'url' => home_url('/'),
                'icon' => null,
                'current' => false,
            ],
        ];

        $breadcrumbs = array_merge($breadcrumbs, $routeBreadcrumbs);

        return $breadcrumbs;
    }

    /**
     * Get breadcrumbs for WordPress pages.
     */
    private function getWordPressBreadcrumbs(): array
    {
        if (is_home()) {
            return $this->getHomeBreadcrumbs();
        }

        if (is_tax()) {
            return $this->getTaxonomyBreadcrumbs();
        }

        if (is_category()) {
            return $this->getCategoryBreadcrumbs();
        }

        if (is_tag()) {
            return $this->getTagBreadcrumbs();
        }

        if (is_archive()) {
            return $this->getArchiveBreadcrumbs();
        }

        if (is_single()) {
            return $this->getSinglePostBreadcrumbs();
        }

        if (is_page()) {
            return $this->getPageBreadcrumbs();
        }

        return [];
    }

    /**
     * Get breadcrumbs for home page.
     */
    private function getHomeBreadcrumbs(): array
    {
        return [
            [
                'label' => get_the_title(get_option('page_for_posts')),
                'url' => get_permalink(get_option('page_for_posts')),
                'icon' => null,
                'current' => true,
            ],
        ];
    }

    /**
     * Get breadcrumbs for taxonomy archive pages.
     * Handles hierarchical taxonomies by including parent terms.
     */
    private function getTaxonomyBreadcrumbs(): array
    {
        return $this->termTrail(get_queried_object());
    }

    /**
     * Get breadcrumbs for category archive pages.
     */
    private function getCategoryBreadcrumbs(): array
    {
        return $this->termTrail(get_queried_object());
    }

    private function getTagBreadcrumbs(): array
    {
        return $this->termTrail(get_queried_object());
    }

    /**
     * Ancestor terms, then the current term. No fake archive crumb.
     *
     * @return array<int, array<string, mixed>>
     */
    private function termTrail(mixed $term): array
    {
        if (! $term instanceof \WP_Term) {
            return [];
        }

        $breadcrumbs = [];
        $ancestors = array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy'));

        foreach ($ancestors as $ancestorId) {
            $ancestor = get_term((int) $ancestorId, $term->taxonomy);

            if (! $ancestor instanceof \WP_Term) {
                continue;
            }

            $link = get_term_link($ancestor);
            $breadcrumbs[] = [
                'label' => $ancestor->name,
                'url' => is_wp_error($link) ? '' : $link,
                'icon' => null,
                'current' => false,
            ];
        }

        $link = get_term_link($term);
        $breadcrumbs[] = [
            'label' => $term->name,
            'url' => is_wp_error($link) ? '' : $link,
            'icon' => null,
            'current' => true,
        ];

        return $breadcrumbs;
    }

    /**
     * Get breadcrumbs for post type archive pages.
     */
    private function getArchiveBreadcrumbs(): array
    {
        $postType = get_query_var('post_type');

        if (is_array($postType)) {
            $postType = $postType[0] ?? 'post';
        }

        if (! is_string($postType) || $postType === '') {
            $postType = 'post';
        }

        $object = get_post_type_object($postType);
        $url = get_post_type_archive_link($postType);

        return [
            [
                'label' => $object->labels->name ?? $postType,
                'url' => $url ?: '',
                'icon' => null,
                'current' => true,
            ],
        ];
    }

    /**
     * Get breadcrumbs for regular WordPress pages.
     * Includes parent pages if the current page has a parent.
     */
    private function getPageBreadcrumbs(): array
    {
        $page = get_queried_object(); // @phpstan-ignore-line

        if (! $page instanceof \WP_Post) {
            return [];
        }

        $pageModel = PostFactory::make($page, false, false, false);

        if (! $pageModel || ! $pageModel instanceof PostEntity) {
            return [];
        }

        $breadcrumbs = [];

        // If page has a parent, build parent chain
        if ($pageModel->parent) {
            $ancestors = get_post_ancestors($pageModel->id);
            $ancestors = array_reverse($ancestors);

            foreach ($ancestors as $ancestorId) {
                $ancestorPost = get_post($ancestorId);
                if ($ancestorPost && $ancestorPost->post_type === 'page') {
                    $ancestorModel = PostFactory::make($ancestorPost, false, false, false);
                    if ($ancestorModel && $ancestorModel instanceof PostEntity) {
                        $breadcrumbs[] = [
                            'label' => $ancestorModel->title,
                            'url' => $ancestorModel->permalink(),
                            'icon' => null,
                            'current' => false,
                        ];
                    }
                }
            }
        }

        // Add current page
        $breadcrumbs[] = [
            'label' => $pageModel->title,
            'url' => $pageModel->permalink(),
            'icon' => null,
            'current' => true,
        ];

        return $breadcrumbs;
    }

    /**
     * Get breadcrumbs for single post pages.
     * Shows blog page for 'post' type, category hierarchy for other post types.
     */
    private function getSinglePostBreadcrumbs(): array
    {
        $post = get_queried_object(); // @phpstan-ignore-line

        if (! $post instanceof \WP_Post) {
            return [];
        }

        $postModel = PostFactory::make($post, false, false, false);

        if (! $postModel || ! $postModel instanceof PostEntity) {
            return [];
        }

        $post_type = get_post_type($post);
        $breadcrumbs = [];

        // For 'post' type, show blog page breadcrumb
        if ($post_type === 'post') {
            $page_for_posts = get_option('page_for_posts');
            if ($page_for_posts) {
                $breadcrumbs[] = [
                    'label' => get_the_title($page_for_posts),
                    'url' => get_permalink($page_for_posts),
                    'icon' => null,
                    'current' => false,
                ];
            }
        } else {
            // For other post types, show category hierarchy
            $breadcrumbs = $this->getCategoryBreadcrumbsForPost($postModel);
        }

        // Add current post
        $breadcrumbs[] = [
            'label' => $postModel->title,
            'url' => $postModel->permalink(), // @phpstan-ignore-line
            'icon' => null,
            'current' => true,
        ];

        return $breadcrumbs;
    }

    /**
     * Get category breadcrumbs for a post.
     * Shows one category per hierarchy level, ordered by depth.
     *
     * @param  PostEntity|Page|Post  $postModel  Post model instance
     * @return array Breadcrumb items
     */
    private function getCategoryBreadcrumbsForPost(PostEntity|Page|Post $postModel): array
    {
        // Check if post model uses CommonFields trait and has getCategories method
        if (! method_exists($postModel, 'getCategories')) {
            return [];
        }

        $categories = $postModel->getCategories();

        if (empty($categories)) {
            return [];
        }

        // Build category path (one per level)
        $categoryPath = $this->buildCategoryPath($categories);

        // Convert to breadcrumb format
        return array_map(function ($category) {
            return [
                'label' => $category->name,
                'url' => $category->permalink(),
                'icon' => null,
                'current' => false,
            ];
        }, $categoryPath);
    }

    /**
     * Build a category path with one category per hierarchy level.
     *
     * @param  array  $categories  Array of Category models
     * @return array Ordered array of categories from parent to child
     */
    private function buildCategoryPath(array $categories): array
    {
        // Create lookup map for efficient parent searching
        $categoryMap = [];
        foreach ($categories as $category) {
            $categoryMap[$category->id] = $category;
        }

        // Group categories by depth
        $categoriesByDepth = [];
        foreach ($categories as $category) {
            $depth = $this->getCategoryDepth($category->id, 'category');
            $categoriesByDepth[$depth][] = $category;
        }

        if (empty($categoriesByDepth)) {
            return [];
        }

        // Start from deepest level
        $deepestLevel = max(array_keys($categoriesByDepth));
        $deepestCategory = $categoriesByDepth[$deepestLevel][0];

        // Build path backwards from deepest category
        $path = [$deepestCategory];
        $currentCategory = $deepestCategory;

        // Traverse up the hierarchy, only including assigned categories
        while ($currentCategory->parent && isset($categoryMap[$currentCategory->parent])) {
            $parentCategory = $categoryMap[$currentCategory->parent];
            array_unshift($path, $parentCategory);
            $currentCategory = $parentCategory;
        }

        return $path;
    }

    /**
     * Calculate the depth of a category (how many levels deep it is).
     *
     * @param  int  $termId  Term ID
     * @param  string  $taxonomy  Taxonomy name
     * @return int Depth level (0 = top level, 1 = second level, etc.)
     */
    private function getCategoryDepth(int $termId, string $taxonomy): int
    {
        if ($taxonomy !== 'category') {
            return 0;
        }

        $category = Category::find($termId);
        if (! $category || $category->isParent()) {
            return 0;
        }

        $ancestors = get_ancestors($termId, $taxonomy, 'taxonomy');

        return count($ancestors);
    }
}
