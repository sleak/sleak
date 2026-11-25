<?php

namespace App\Integrations\Typesense\Hooks;

use App\Integrations\PolylangPro\Polylang;
use App\Integrations\Typesense\Services\TypesenseSearchService;
use Illuminate\Support\Facades\Log;

class SearchQueryHook
{
    protected TypesenseSearchService $searchService;
    protected ?int $foundPosts = null;
    protected ?array $searchMetadata = null;

    public function __construct(TypesenseSearchService $searchService)
    {
        $this->searchService = $searchService;
        $this->registerHooks();
    }

    /**
     * Register WordPress hooks
     *
     * @return void
     */
    protected function registerHooks(): void
    {
        // Hook into main query (priority 10, before default query)
        add_action('pre_get_posts', [$this, 'interceptSearchQuery'], 10, 1);

        // Filter found_posts to set correct count from Typesense
        add_filter('found_posts', [$this, 'setFoundPosts'], 10, 2);
        add_filter('posts_clauses', [$this, 'limitToProvidedIds'], 10, 2);
    }

    /**
     * Intercept WordPress search query
     *
     * @param \WP_Query $query
     * @return void
     */
    public function interceptSearchQuery(\WP_Query $query): void
    {
        // Reset found posts count
        $this->foundPosts = null;

        if (!is_search() || !$query->is_main_query()) {
            return;
        }

        $searchQuery = get_query_var('s');
        if (empty($searchQuery)) {
            return;
        }

        try {
            $page = get_query_var('paged') ?: 1;
            $perPage = get_option('posts_per_page', 10);

            $language = Polylang::language();

            // Perform Typesense search
            $results = $this->searchService->search($searchQuery, [
                'per_page' => $perPage,
                'page' => $page,
                'language' => $language,
            ]);

            if ($results !== null && $results->isNotEmpty()) {
                // Filter out categories - WordPress search only handles posts
                // Get post IDs from results (exclude Category instances)
                $postIds = $results->filter(function($item) {
                    return !($item instanceof \App\Taxonomies\Category);
                })->map(fn($post) => (int) $post->id)->toArray();

                if (!empty($postIds)) {
                    $query->set('s', '');
                    
                    // Set query parameters
                    $query->set('post__in', $postIds);
                    $query->set('orderby', 'post__in');
                    $query->set('posts_per_page', $perPage);
                    $query->set('post_status', 'publish');
                    $query->set('typesense_paged_ids', true);
                }

                // Get total count from Typesense metadata
                $metadata = $this->searchService->getLastSearchMetadata();
                if ($metadata !== null) {
                    $this->foundPosts = $metadata['found'] ?? count($postIds);
                } else {
                    $this->foundPosts = count($postIds);
                }
            }
        } catch (\Exception $e) {
            // Fallback to default WordPress search
            Log::error("Typesense: Failed to intercept search query: " . $e->getMessage());
            $this->foundPosts = null;
        }
    }

    /**
     * Set found posts count from Typesense
     *
     * @param int $foundPosts
     * @param \WP_Query $query
     * @return int
     */
    public function setFoundPosts(int $foundPosts, \WP_Query $query): int
    {
        if ($this->foundPosts !== null && is_search() && $query->is_main_query()) {
            return $this->foundPosts;
        }

        return $foundPosts;
    }

    /**
     * post__in is already one Typesense page. WordPress must not offset inside it.
     *
     * @param  array<string, string>  $clauses
     * @return array<string, string>
     */
    public function limitToProvidedIds(array $clauses, \WP_Query $query): array
    {
        if (! $query->get('typesense_paged_ids')) {
            return $clauses;
        }

        $count = count((array) $query->get('post__in'));
        $clauses['limits'] = 'LIMIT 0, '.max($count, 1);

        return $clauses;
    }
}

