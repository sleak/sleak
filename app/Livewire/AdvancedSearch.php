<?php

namespace App\Livewire;

use App\Integrations\PolylangPro\Polylang;
use App\Integrations\Typesense\Services\TypesenseSearchService;
use App\Taxonomies\Category;
use App\Utilities\PostFactory;
use App\Utilities\PostQuery;
use App\Utilities\Slug;
use Livewire\Attributes\Url;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class AdvancedSearch extends Component
{

    /**
     * The search query (from route parameter).
     */
    public string $query = '';

    /**
     * Comma-separated category slugs from URL.
     */
    #[Url]
    public string $filter_categories = '';

    /**
     * Sort order: relevance, newest, or oldest.
     */
    #[Url]
    public string $sort = 'relevance';

    /**
     * The current language code.
     */
    public string $language = 'sv';

    /**
     * Search result IDs (serializable).
     * Array of ['id' => int, 'type' => 'post'|'category']
     */
    public array $resultIds = [];

    /**
     * Search result highlights keyed by "{type}_{id}".
     * Values: ['title' => string|null, 'excerpt' => string|null]
     */
    public array $highlights = [];

    /**
     * Items per page
     */
    public int $perPage = 9;

    /**
     * Current page number
     */
    public int $currentPage = 1;

    /**
     * Available category facets from Typesense.
     */
    public array $facets = [];

    /**
     * Total number of results.
     */
    public int $totalResults = 0;

    /**
     * Search time in milliseconds (from Typesense).
     */
    public int $searchTimeMs = 0;

    /**
     * Mount the component.
     */
    public function mount(?string $query = null)
    {
        $this->resultIds = [];
        
        // Initialize language from Polylang
        $this->language = $this->getCurrentLanguage();
        
        // Set query from route parameter if provided
        if ($query !== null) {
            // Decode query slug back to readable text
            $this->query = Slug::denormalize($query);
        }
        
        // Perform search if query exists on mount
        if (!empty($this->query)) {
            $this->performSearch();
        }
    }

    /**
     * Updated query - perform search when query changes and update route.
     * 
     * @return void
     */
    public function updatedQuery()
    {
        $this->currentPage = 1;
        $this->performSearch();
        $this->updateRouteUrl();
    }

    /**
     * Update route URL using pushState
     * 
     * @return void
     */
    protected function updateRouteUrl(): void
    {
        $currentLanguage = Polylang::currentLanguage();
        $searchSlug = $currentLanguage === 'en' ? 'search' : 'sok';
        $basePath = '/' . $searchSlug;
        
        if (!empty($this->query)) {
            $basePath .= '/' . Slug::normalize($this->query);
        }

        // Build query string for filters
        $queryParams = [];
        if (!empty($this->filter_categories)) {
            $queryParams['filter_categories'] = $this->filter_categories;
        }
        
        if ($this->sort !== 'relevance') {
            $queryParams['sort'] = $this->sort;
        }

        $url = $basePath;
        if (!empty($queryParams)) {
            $url .= '?' . http_build_query($queryParams);
        }

        // Dispatch JavaScript event to update URL without page reload
        $this->dispatch('update-search-route', url: $url);
    }

    /**
     * Updated filter_categories - perform search when filters change.
     * 
     * @return void
     */
    public function updatedFilterCategories()
    {
        $this->currentPage = 1;
        
        if (!empty($this->query)) {
            $this->performSearch();
            $this->updateRouteUrl();
        }
    }

    /**
     * Updated sort - perform search when sort changes.
     * 
     * @return void
     */
    public function updatedSort()
    {
        $this->currentPage = 1;

        if (!empty($this->query)) {
            $this->performSearch();
            $this->updateRouteUrl();
        }
    }

    /**
     * Perform the search.
     * 
     * @return void
     */
    public function performSearch()
    {
        if (empty($this->query)) {
            $this->resultIds = [];
            $this->highlights = [];
            $this->facets = [];
            $this->totalResults = 0;
            $this->searchTimeMs = 0;
            $this->currentPage = 1;
            
            return;
        }

        // Reset to first page when performing new search
        if ($this->currentPage === 1) {
            $this->resultIds = [];
        }

        // Check if Typesense is enabled before trying to use it
        if (!config('typesense.enabled', true)) {
            $this->performDatabaseSearch();

            return;
        }

        try {
            $searchService = app(TypesenseSearchService::class);

            // Parse category filters
            $categoryFilters = $this->parseSlugs($this->filter_categories);

            // Facets: run separate query WITHOUT category filter so counts reflect full search result set.
            // This keeps all facets visible with correct counts when filters are selected.
            $unfilteredFacets = [];
            if ($this->currentPage === 1) {
                $searchService->search($this->query, [
                    'per_page' => 0,
                    'page' => 1,
                    'language' => $this->language,
                    'categories' => null,
                    'sort' => $this->sort,
                    'hydrate' => false,
                ]);
                $unfilteredFacets = $this->getCategoryFacets($searchService);
            }

            // Results: run search WITH category filter
            $typesenseResults = $searchService->search($this->query, [
                'per_page' => $this->perPage,
                'page' => $this->currentPage,
                'language' => $this->language,
                'categories' => !empty($categoryFilters) ? $categoryFilters : null,
                'sort' => $this->sort,
                'hydrate' => false,
            ]);

            // If Typesense search succeeded (even if empty), use those results
            if ($typesenseResults !== null) {
                $newResultIds = [];
                $newHighlights = [];

                foreach ($typesenseResults as $result) {
                    $key = $result['type'] . '_' . $result['id'];

                    $newResultIds[] = [
                        'id' => $result['id'],
                        'type' => $result['type'],
                    ];

                    $newHighlights[$key] = [
                        'title' => $result['highlight']['title'] ?? null,
                        'excerpt' => $result['highlight']['excerpt'] ?? null,
                    ];
                }

                // Append to existing result IDs if loading more, otherwise replace
                if ($this->currentPage > 1) {
                    $this->resultIds = array_merge($this->resultIds, $newResultIds);
                    $this->highlights = array_merge($this->highlights, $newHighlights);
                } else {
                    $this->resultIds = $newResultIds;
                    $this->highlights = $newHighlights;
                }

                if ($this->currentPage === 1) {
                    $this->facets = $unfilteredFacets;
                }

                $metadata = $searchService->getLastSearchMetadata();
                $this->totalResults = $metadata['found'] ?? 0;
                $this->searchTimeMs = $metadata['search_time_ms'] ?? 0;
                
                return;
            }

            // Typesense returned null (connection failed or error) - fall through to fallback
        } catch (\Exception $e) {
            Log::error('Typesense search failed: ' . $e->getMessage());
        }

        // Fallback to database search when Typesense is unavailable or returns null
        $this->performDatabaseSearch();
    }

    /**
     * Perform database search using PostQuery
     *
     * @return void
     */
    protected function performDatabaseSearch(): void
    {
        $orderby = 'relevance';
        $order = 'DESC';

        if ($this->sort === 'newest') {
            $orderby = 'date';
            $order = 'DESC';
        } elseif ($this->sort === 'oldest') {
            $orderby = 'date';
            $order = 'ASC';
        }

        $query = PostQuery::create()
            ->types('any')
            ->set('s', $this->query)
            ->set('orderby', $orderby)
            ->set('order', $order)
            ->whereTax('language', [$this->language], 'slug', 'IN');

        // Add category filters if any
        $categorySlugs = $this->parseSlugs($this->filter_categories);
        if (!empty($categorySlugs)) {
            foreach ($categorySlugs as $slug) {
                $query->whereTax('categories', [$slug], 'slug', 'IN');
            }
        }

        // Get paginated results
        $result = $query->paginate($this->perPage, $this->currentPage);

        // Extract IDs from model objects for serialization
        $newResultIds = [];
        foreach ($result['data'] as $post) {
            $newResultIds[] = ['id' => $post->id, 'type' => 'post'];
        }

        // Append to existing result IDs if loading more, otherwise replace
        if ($this->currentPage > 1) {
            $this->resultIds = array_merge($this->resultIds, $newResultIds);
        } else {
            $this->resultIds = $newResultIds;
            $this->highlights = [];
        }

        // Only set facets on first page
        if ($this->currentPage === 1) {
            $this->facets = [];
        }

        $this->totalResults = $result['pagination']['total'] ?? count($result['data']);
    }

    /**
     * Toggle category filter
     */
    public function toggleCategory(string $slug)
    {
        $slugs = $this->parseSlugs($this->filter_categories);

        if (in_array($slug, $slugs)) {
            $slugs = array_values(array_diff($slugs, [$slug]));
        } else {
            $slugs[] = $slug;
        }

        $this->filter_categories = implode(',', $slugs);
        $this->currentPage = 1;
        
        if (!empty($this->query)) {
            $this->performSearch();
            $this->updateRouteUrl();
        }
    }

    /**
     * Check if category is selected
     */
    public function isCategorySelected(string $slug): bool
    {
        $slugs = $this->parseSlugs($this->filter_categories);

        return in_array($slug, $slugs);
    }

    /**
     * Check if any filters are active
     */
    public function hasActiveFilters(): bool
    {
        return !empty($this->parseSlugs($this->filter_categories));
    }

    /**
     * Clear all filters
     */
    public function clearFilters()
    {
        $this->filter_categories = '';
        $this->currentPage = 1;
        
        if (!empty($this->query)) {
            $this->performSearch();
            $this->updateRouteUrl();
        }
    }

    /**
     * Load more results
     */
    public function loadMore()
    {
        $this->currentPage++;
        $this->performSearch();
    }

    /**
     * Check if there are more results to load
     */
    public function hasMore(): bool
    {
        $showing = count($this->resultIds);
        return $showing < $this->totalResults;
    }

    /**
     * Parse comma-separated slugs into array
     */
    protected function parseSlugs(string $slugs): array
    {
        if (empty($slugs)) {
            return [];
        }

        return array_filter(array_map('trim', explode(',', $slugs)));
    }


    /**
     * Get current language code and normalize it
     *
     * @return string
     */
    protected function getCurrentLanguage(): string
    {
        return Polylang::currentLanguage() ?: 'sv';
    }

    /**
     * Get hydrated result models
     *
     * @return array
     */
    public function getResultsProperty(): array
    {
        if (empty($this->resultIds)) {
            return [];
        }

        $results = [];
        foreach ($this->resultIds as $resultData) {
            $id = $resultData['id'];
            $type = $resultData['type'] ?? 'post';

            if ($type === 'category') {
                $term = get_term($id, 'categories');

                if ($term && !is_wp_error($term)) {
                    $results[] = Category::hydrate($term);
                }
            } else {
                $post = get_post($id);

                if ($post) {
                    $results[] = PostFactory::make($post);
                }
            }
        }

        return $results;
    }

    /**
     * Get sort options for the combobox
     *
     * @return array
     */
    public function getSortOptionsProperty(): array
    {
        return [
            ['value' => 'relevance', 'label' => __('Relevance', 'sleak')],
            ['value' => 'newest', 'label' => __('Newest first', 'sleak')],
            ['value' => 'oldest', 'label' => __('Oldest first', 'sleak')],
        ];
    }

    /**
     * Get category facets from Typesense and enrich with category names from database
     *
     * @param TypesenseSearchService $searchService
     * @return array
     */
    protected function getCategoryFacets(TypesenseSearchService $searchService): array
    {
        $facets = $searchService->getCategoryFacets();
        $enrichedFacets = [];

        foreach ($facets as $facet) {
            $categorySlug = $facet['value'] ?? '';
            $categoryCount = $facet['count'] ?? 0;

            // Try to get category name from slug
            /** @var Category|null $category */
            $category = Category::query()
                ->whereTax('language', [$this->language], 'slug', 'IN')
                ->where('slug', $categorySlug)
                ->first();

            $categoryName = $category ? $category->name : $categorySlug;

            if ($categoryName) {
                $enrichedFacets[] = (object) [
                    'value' => $categorySlug,
                    'count' => $categoryCount,
                    'name' => $categoryName,
                    'color' => $category ? $category->color() : null,
                ];
            }
        }

        return $enrichedFacets;
    }

    /**
     * Render the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.advanced-search');
    }
}
