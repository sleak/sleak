<div x-data @update-search-route.window="updateRoute($event.detail.url)">
    <x-organizers.section theme-color="primary" vertical-align="center" size="lg">
        <x-organizers.container size="prose" vertical-spacing="relaxed" text-align="center">
            <x-ui.heading :level="1" size="heading-xl">
                {!! sprintf(__('Search results for "%s"', 'sleak'), $query) !!}
            </x-ui.heading>

            <div class="max-w-2xl mx-auto">
                <x-forms.label for="search-query" class="sr-only">{{ __('Search', 'sleak') }}</x-forms.label>
                <x-forms.input 
                    wire:model.live.debounce.200ms="query"
                    id="search-query"
                    input-name="q"
                    type="search"
                    :value="$query"
                    placeholder="{{ __('Search', 'sleak') }}"
                    leading-icon="magnifying-glass"
                    size="lg"
                    autocomplete="off"
                />
            </div>

            @if(!empty($facets))
                <div wire:key="facets-{{ $filter_categories }}">
                    <x-ui.heading :level="2" size="heading-sm" class="sr-only">
                        {{ __('Filter by category', 'sleak') }}
                    </x-ui.heading>
                    
                    <div class="flex flex-wrap justify-center gap-default mt-4">
                        @foreach($facets as $facet)
                            @set($categorySlug, $facet->value ?? '')
                            @set($categoryCount, $facet->count ?? 0)
                            @set($categoryName, $facet->name ?? $categorySlug)
                            
                            @if($categoryName)
                                <div wire:click="toggleCategory('{{ $categorySlug }}')" wire:key="facet-{{ $categorySlug }}" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-wait">
                                    <x-forms.check-button 
                                        id="filter-category-{{ $categorySlug }}" 
                                        input-name="filter_category" 
                                        :value="$categorySlug" 
                                        :theme-color="$facet->color"
                                        :checked="$this->isCategorySelected($categorySlug)"
                                        size="sm"
                                    >
                                        <span>{!! $categoryName !!}</span>
                                        <x-ui.badge size="xs" :theme-color="$facet->color" pill>{!! $categoryCount !!}</x-ui.badge>
                                    </x-forms.check-button>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            @if($this->hasActiveFilters())
                <x-ui.link :link="['href' => '#']" wire:click.prevent="clearFilters" wire:loading.attr="disabled" size="sm" class="space-x-compact">
                    <x-ui.icon size="xs">
                        <x-heroicon-o-trash />
                    </x-ui.icon>

                    <span wire:loading.remove wire:target="clearFilters">{{ __('Clear filters', 'sleak') }}</span>
                    <span wire:loading wire:target="clearFilters">{{ __('Clearing...', 'sleak') }}</span>
                </x-ui.link>
            @endif
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container>
            <div wire:loading wire:target="performSearch,updatedQuery,toggleCategory,clearFilters,updatedSort,sort" class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-default">
                    @for ($i = 0; $i < 8; $i++)
                        <x-content.card>
                            <x-slot name="image">
                                <div class="w-full h-55 bg-muted bg-page rounded-subtle animate-pulse"></div>
                            </x-slot>

                            <div class="space-y-default">
                                <div class="h-6 bg-muted bg-subtle rounded-subtle animate-pulse w-3/4"></div>
                                <div class="h-4 bg-muted bg-subtle rounded-subtle animate-pulse w-full"></div>
                                <div class="h-4 bg-muted bg-subtle rounded-subtle animate-pulse w-5/6"></div>
                                <div class="h-4 bg-muted bg-subtle rounded-subtle animate-pulse w-4/6"></div>
                            </div>
                        </x-content.card>
                    @endfor
                </div>
            </div>

            <div wire:loading.remove wire:target="performSearch,updatedQuery,toggleCategory,clearFilters,updatedSort,sort" class="space-y-relaxed">
                @if (!empty($query))
                    @set($results, $this->results)
                    @if (!empty($results))
                        @set($showing, count($resultIds))
                        @set($total, $totalResults)
                        
                        @if($total > 0)
                            <div class="flex flex-wrap items-center justify-between gap-default">
                                <p aria-live="polite">
                                    {{ sprintf(__('Showing %s of %s results', 'sleak'), $showing, $total) }}
                                    
                                    @if($searchTimeMs > 0)
                                        <span class="text-muted">({{ sprintf(__('query time: %s ms', 'sleak'), number_format($searchTimeMs, 0, ',', ' ')) }})</span>
                                    @endif
                                </p>

                                <div class="w-full sm:w-auto sm:min-w-[200px]" wire:ignore>
                                    <x-forms.combobox
                                        wireModel="sort"
                                        :options="$this->sortOptions"
                                        :value="$sort"
                                        :placeholder="__('Sort by', 'sleak')"
                                        size="sm"
                                    />
                                </div>
                            </div>
                        @endif

                        <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-default">
                            @foreach ($results as $result)
                                @if($result instanceof \App\Taxonomies\Category)
                                    @set($highlightData, $highlights['category_' . $result->id] ?? [])
                                    @includeFirst(['partials.taxonomies.content-category'], [
                                        'category' => $result,
                                        'custom_title' => $highlightData['title'] ?? null,
                                        'custom_excerpt' => $highlightData['excerpt'] ?? null,
                                        'element' => 'li',
                                    ])
                                @else
                                    @set($color, method_exists($result, 'getPrimaryCategory') ? $result->getPrimaryCategory()?->color() ?? null : null)
                                    @set($highlightData, $highlights['post_' . $result->id] ?? [])
                                    @includeFirst(['partials.post-types.content-' . $result->type, 'partials.post-types.content'], [
                                        'entity' => $result,
                                        'color' => $color,
                                        'custom_title' => $highlightData['title'] ?? null,
                                        'custom_excerpt' => $highlightData['excerpt'] ?? null,
                                        'element' => 'li',
                                    ])
                                @endif
                            @endforeach
                        </ul>

                        @if($this->hasMore())
                            <div class="text-center mt-12">
                                <x-ui.button type="button" theme-color="primary" wire:click="loadMore" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="loadMore">{{ __('Show more', 'sleak') }}</span>
                                    <span wire:loading wire:target="loadMore">{{ __('Loading...', 'sleak') }}</span>
                                </x-ui.button>
                            </div>
                        @endif
                    @else
                        <x-ui.alert type="warning">
                            <p>{{ sprintf(__('Nothing found for "%s"', 'sleak'), $query) }}</p>
                        </x-ui.alert>
                    @endif
                @else
                    <x-ui.alert>
                        <p>{{ __('Enter a search query to begin', 'sleak') }}</p>
                    </x-ui.alert>
                @endif
            </div>
        </x-organizers.container>
    </x-organizers.section>
</div>

<script>
    function updateRoute(url) {
        if (typeof window !== 'undefined' && window.history && window.history.pushState) {
            window.history.pushState({}, '', url);
        }
    }
</script>