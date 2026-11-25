<?php

namespace App\Features\Search\Livewire;

use Sleak\Query\PostEntity;
use App\Integrations\PolylangPro\Polylang;
use App\Integrations\Typesense\Services\TypesenseSearchService;
use App\Taxonomies\Category;
use Sleak\Query\PostQuery;
use Sleak\Support\Slug;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Search extends Component
{
    /**
     * The search query.
     */
    public string $query = '';

    /**
     * The current language code.
     */
    #[Locked]
    public string $language = '';

    /**
     * Search results.
     */
    #[Locked]
    public $results;

    /**
     * Mount the component.
     */
    public function mount()
    {
        if (is_admin()) {
            return;
        }

        $this->results = collect();

        // Initialize language from Polylang
        $this->language = $this->getCurrentLanguage();

        // Perform search if query exists on mount
        if (! empty($this->query)) {
            $this->performSearch();
        }
    }

    /**
     * Handle form submission - redirect to custom search route.
     */
    public function search()
    {
        if (empty($this->query)) {
            return;
        }

        $routeName = route_name('search', $this->language);

        return redirect()->route($routeName, ['query' => Slug::normalize($this->query)]);
    }

    /**
     * Updated query - perform search when query changes.
     *
     * @return void
     */
    public function updatedQuery()
    {
        $this->performSearch();
    }

    /**
     * Perform the search.
     *
     * @return void
     */
    public function performSearch()
    {
        if (empty($this->query)) {
            $this->results = collect();

            return;
        }

        // Check if Typesense is enabled before trying to use it
        if (! config('typesense.enabled', false)) {
            $this->performDatabaseSearch();

            return;
        }

        try {
            $searchService = app(TypesenseSearchService::class);
            $typesenseResults = $searchService->search($this->query, [
                'per_page' => 10,
                'language' => $this->language,
            ]);

            // If Typesense search succeeded (even if empty), use those results
            if ($typesenseResults !== null) {
                $results = [];

                // Results are already hydrated (PostEntity or Category instances)
                foreach ($typesenseResults as $item) {
                    try {
                        if ($item instanceof PostEntity || $item instanceof Category) {
                            $results[] = $this->formatResult($item);
                        }
                    } catch (\Exception $e) {
                        Log::error('Typesense: Error formatting result: '.$e->getMessage());
                    }
                }

                $this->results = collect($results);

                return;
            }

            // Typesense returned null (connection failed or error) - fall through to fallback
        } catch (\Exception $e) {
            // Typesense threw an exception - fall through to fallback
            Log::error('Typesense search failed: '.$e->getMessage());
        }

        // Fallback to database search when Typesense is unavailable or returns null
        $this->performDatabaseSearch();
    }

    /**
     * Perform database search using PostQuery
     */
    protected function performDatabaseSearch(): void
    {
        $posts = PostQuery::create()
            ->types('any')
            ->set('s', $this->query)
            ->set('orderby', 'relevance');

        if (Polylang::currentLanguage()) {
            $posts->whereTax('language', [$this->language], 'slug', 'IN');
        }

        $posts = $posts->limit(5)->get();

        $results = [];

        foreach ($posts as $post) {
            $results[] = $this->formatResult($post);
        }

        $this->results = collect($results);
    }

    /**
     * Format a PostEntity or Category into a result array.
     *
     * @param  PostEntity|Category  $item
     */
    protected function formatResult($item): array
    {
        if ($item instanceof Category) {
            $imageId = $item->imageId();

            return [
                'id' => $item->id,
                'url' => $item->permalink(),
                'title' => is_array($item->name) ? '' : ($item->name ?? ''),
                'excerpt' => $item->description ?? '',
                'image_id' => $imageId,
            ];
        }

        $imageId = $item->hasImage() ? $item->thumbnail_id : null;

        return [
            'id' => $item->id,
            'url' => $item->permalink(),
            'title' => is_array($item->title) ? '' : ($item->title ?? ''),
            'excerpt' => $item->excerpt ?? '',
            'image_id' => $imageId,
        ];
    }

    /**
     * Get current language code and normalize it
     */
    protected function getCurrentLanguage(): string
    {
        return Polylang::language();
    }

    /**
     * Render the component.
     *
     * @return View
     */
    public function render()
    {
        return view('features.search.search');
    }
}
