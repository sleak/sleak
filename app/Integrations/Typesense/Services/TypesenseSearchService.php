<?php

namespace App\Integrations\Typesense\Services;

use App\Abstracts\BasePostModel;
use App\Integrations\PolylangPro\Polylang;
use App\Integrations\Typesense\Clients\TypesenseClient;
use App\Taxonomies\Category;
use App\Utilities\PostFactory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class TypesenseSearchService
{
    protected TypesenseClient $client;
    protected TypesenseIndexer $indexer;
    protected ?array $lastSearchResponse = null;

    public function __construct(TypesenseClient $client, TypesenseIndexer $indexer)
    {
        $this->client = $client;
        $this->indexer = $indexer;
    }

    /**
     * Search documents
     *
     * @param string $query
     * @param array $options Options array. Set 'hydrate' => false to return formatted results without hydrating models.
     * @return Collection|array|null Collection of BasePostModel and Category instances when hydrated, formatted array when hydrate=false
     */
    public function search(string $query, array $options = [])
    {
        if (empty($query)) {
            $hydrate = $options['hydrate'] ?? true;
            return $hydrate ? collect([]) : [];
        }

        $language = $options['language'] ?? Polylang::currentLanguage()
            ?? config('typesense.default_language', 'sv');

        if (!$language) {
            return null;
        }

        // Build search parameters
        $searchParams = $this->buildSearchParams($query, $options);

        // Get collection name
        $collectionName = $this->indexer->getCollectionName($language);

        // Perform search
        $results = $this->client->searchDocuments($collectionName, $searchParams);

        if ($results === null) {
            $this->lastSearchResponse = null;
            return null;
        }

        // Store response for metadata access (regardless of hydration setting)
        $this->lastSearchResponse = $results;

        // Check if hydration is disabled
        $hydrate = $options['hydrate'] ?? true;
        
        if (!$hydrate) {
            // Format results without hydrating models
            return $this->formatResultsWithoutHydration($results);
        }

        // Format and return hydrated results
        return $this->formatResults($results, $options);
    }

    /**
     * Build Typesense search parameters
     *
     * @param string $query
     * @param array $options
     * @return array
     */
    protected function buildSearchParams(string $query, array $options): array
    {
        $sort = $options['sort'] ?? 'relevance';

        $sortByMap = [
            'relevance' => '_text_match:desc,date:desc',
            'newest' => 'date:desc',
            'oldest' => 'date:asc',
        ];
        $sortBy = $sortByMap[$sort] ?? '_text_match:desc,date:desc';

        $params = [
            'q' => $query,
            'query_by' => 'title,content,excerpt,category_names,tag_names',
            'per_page' => $options['per_page'] ?? 10,
            'page' => $options['page'] ?? 1,
            'sort_by' => $sortBy,
        ];

        // Add facet_by for categories
        $params['facet_by'] = 'categories';
        $params['max_facet_values'] = $options['max_facet_values'] ?? 100;

        // Request highlights for title (full) and excerpt (snippet)
        $params['highlight_fields'] = 'title,excerpt';
        $params['highlight_full_fields'] = 'title';

        // Build filter_by from facets
        $filters = [];

        if (!empty($options['post_type'])) {
            $postTypes = is_array($options['post_type']) ? $options['post_type'] : [$options['post_type']];
            $postTypeFilters = array_map(fn($type) => "post_type:={$type}", $postTypes);
            $filters[] = '(' . implode(' || ', $postTypeFilters) . ')';
        }

        if (!empty($options['categories'])) {
            $categories = is_array($options['categories']) ? $options['categories'] : [$options['categories']];
            $categoryFilters = array_map(fn($cat) => "categories:={$cat}", $categories);
            $filters[] = '(' . implode(' || ', $categoryFilters) . ')';
        }

        if (!empty($options['tags'])) {
            $tags = is_array($options['tags']) ? $options['tags'] : [$options['tags']];
            $tagFilters = array_map(fn($tag) => "tags:={$tag}", $tags);
            $filters[] = '(' . implode(' || ', $tagFilters) . ')';
        }

        if (!empty($filters)) {
            $params['filter_by'] = implode(' && ', $filters);
        }

        return $params;
    }

    /**
     * Extract highlight data from Typesense hit (supports both array and object format)
     *
     * @param array $hit Single hit from Typesense response
     * @return array ['title' => string|null, 'excerpt' => string|null]
     */
    protected function extractHighlights(array $hit): array
    {
        $title = null;
        $excerpt = null;

        // Object format: highlight.title.snippet, highlight.title.value
        $highlightObj = $hit['highlight'] ?? [];
        if (!empty($highlightObj)) {
            $title = $highlightObj['title']['value'] ?? $highlightObj['title']['snippet'] ?? null;
            $excerpt = $highlightObj['excerpt']['value'] ?? $highlightObj['excerpt']['snippet'] ?? null;
        }

        // Array format: highlights[{field, snippet, value}]
        if ($title === null && $excerpt === null) {
            $highlights = $hit['highlights'] ?? [];

            foreach ($highlights as $h) {
                $field = $h['field'] ?? '';
                $value = $h['value'] ?? $h['snippet'] ?? null;
                
                if ($field === 'title') {
                    $title = $value;
                } elseif ($field === 'excerpt') {
                    $excerpt = $value;
                }
            }
        }

        return [
            'title' => $title,
            'excerpt' => $excerpt,
        ];
    }

    /**
     * Extract and normalize hit data from Typesense response
     *
     * @param array $hit Single hit from Typesense response
     * @return array|null Normalized data with 'id', 'type', 'document', and 'highlight', or null if invalid
     */
    protected function normalizeHit(array $hit): ?array
    {
        $document = $hit['document'] ?? [];
        if (!isset($document['id'])) {
            return null;
        }

        $highlight = $this->extractHighlights($hit);
        $documentType = $document['document_type'] ?? 'post';
        $id = $document['id'];

        if ($documentType === 'category') {
            $categoryId = str_replace('category_', '', $id);

            return [
                'id' => (int) $categoryId,
                'type' => 'category',
                'document' => $document,
                'highlight' => $highlight,
            ];
        }

        return [
            'id' => (int) $id,
            'type' => 'post',
            'document' => $document,
            'highlight' => $highlight,
        ];
    }

    /**
     * Format Typesense results without hydrating models
     *
     * @param array $typesenseResults
     * @return array Formatted results array with id, type, and document data
     */
    protected function formatResultsWithoutHydration(array $typesenseResults): array
    {
        $hits = $typesenseResults['hits'] ?? [];
        $results = [];

        foreach ($hits as $hit) {
            $normalized = $this->normalizeHit($hit);

            if ($normalized !== null) {
                $results[] = $normalized;
            }
        }

        return $results;
    }

    /**
     * Format Typesense results into post models and category models
     *
     * @param array $typesenseResults
     * @param array $options
     * @return Collection
     */
    protected function formatResults(array $typesenseResults, array $options = []): Collection
    {
        $hits = $typesenseResults['hits'] ?? [];
        $results = [];

        foreach ($hits as $hit) {
            $normalized = $this->normalizeHit($hit);
            if ($normalized === null) {
                continue;
            }

            if ($normalized['type'] === 'category') {
                $category = Category::find($normalized['id']);

                if ($category) {
                    $results[] = $category;
                } else {
                    Log::warning("Typesense: Category with ID {$normalized['id']} not found");
                }
            } else {
                $post = PostFactory::make($normalized['id']);
                if ($post instanceof BasePostModel) {
                    $results[] = $post;
                }
            }
        }

        return collect($results);
    }

    /**
     * Get search metadata from last search
     *
     * @return array|null
     */
    public function getLastSearchMetadata(): ?array
    {
        if ($this->lastSearchResponse === null) {
            return null;
        }

        return [
            'found' => $this->lastSearchResponse['found'] ?? 0,
            'page' => $this->lastSearchResponse['page'] ?? 1,
            'search_time_ms' => $this->lastSearchResponse['search_time_ms'] ?? 0,
        ];
    }

    /**
     * Get category facets from last search response
     *
     * @return array Array of category facets with slug and count
     */
    public function getCategoryFacets(): array
    {
        if ($this->lastSearchResponse === null) {
            return [];
        }

        $facetCounts = $this->lastSearchResponse['facet_counts'] ?? [];
        
        foreach ($facetCounts as $facet) {
            if (($facet['field_name'] ?? '') === 'categories') {
                return $facet['counts'] ?? [];
            }
        }

        return [];
    }
}