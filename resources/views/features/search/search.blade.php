<div class="relative" x-data="{ showResults: true }" x-on:keydown.escape.window="showResults = false">
    <form wire:submit="search" class="flex gap-x-default relative md:static">
        <input type="hidden" wire:model="language" />
        <label for="search" class="sr-only">{{ __('Search', 'sleak') }}</label>
        <div class="flex-auto static md:relative">
            <x-forms.label class="sr-only" for="s">{!! __('Search', 'sleak') !!}: </x-forms.label>
            <x-forms.input 
                wire:model.live.debounce.300ms="query"
                id="s"
                name="s"
                type="search"
                :value="get_search_query()"
                placeholder="{!! __('Search', 'sleak') !!}"
                leading-icon="magnifying-glass"
                autocomplete="off"
                x-on:focus="showResults = true"
                x-on:input="showResults = true"
            />
        </div>
    </form>

    <div x-show="showResults && $wire.query" class="flex flex-col">
        <div wire:loading>
            <div class="py-4 space-y-default">
                @for ($i = 0; $i < 3; $i++)
                    <x-content.media image-direction="right" alignment="start" size="xs">
                        <x-slot name="image">
                            <div class="w-full aspect-1/1 bg-muted rounded-subtle animate-pulse"></div>
                        </x-slot>

                        <div class="space-y-compact">
                            <div class="h-5 bg-muted rounded-subtle animate-pulse w-3/4"></div>
                            <div class="h-4 bg-muted rounded-subtle animate-pulse w-1/2"></div>
                            <div class="h-4 bg-muted rounded-subtle animate-pulse w-24"></div>
                        </div>
                    </x-content.media>

                    @if ($i < 4)
                        <hr class="my-4 border-border-subtle">
                    @endif
                @endfor
            </div>
        </div>

        <div wire:loading.remove>
            @if ($query && $results && $results->isNotEmpty())
                <ul class="py-4 space-y-default">
                    @foreach ($results as $result)
                        <x-content.media element="li" image-direction="right" alignment="center" size="xs" clickable>
                            <x-slot name="image">
                                @if($result['image_id'] ?? null)
                                    <x-content.image :id="$result['image_id']" size="medium" aspect-ratio="1" figure-class="w-full h-full" show-caption="false" />
                                @else
                                    <div class="w-full aspect-1/1 bg-muted"></div>
                                @endif
                            </x-slot>

                            <div class="space-y-subtle">
                                <x-ui.heading :level="5" size="body">
                                    <a href="{{ $result['url'] }}" class="after:absolute after:inset-0 after:z-30 outline-none focus-visible:after:outline-none focus-visible:after:ring-2 focus-visible:after:ring-accent focus-visible:after:ring-offset-2 focus-visible:after:ring-offset-page focus-visible:after:rounded-default focus-visible:after:ring-offset-page">
                                        {!! $result['title'] !!}
                                    </a>
                                </x-ui.heading>
                                
                                @if($result['excerpt'])
                                    <p class="text-secondary line-clamp-2">{!! $result['excerpt'] !!}</p>
                                @else
                                    <x-ui.link arrow="right" color="primary">
                                        {!! __('Read More', 'sleak') !!}
                                    </x-ui.link>
                                @endif
                            </div>
                        </x-content.media>

                        @if (!$loop->last)
                            <li role="separator" aria-hidden="true">
                                <hr class="border-border-subtle">
                            </li>
                        @endif
                    @endforeach
                </ul>
            @elseif ($query && $results && $results->isEmpty())
                <div class="py-4">
                    <x-ui.alert type="warning">
                        <p>{{ sprintf(__('Nothing found for "%s"', 'sleak'), $query) }}</p>
                    </x-ui.alert>
                </div>
            @endif
        </div>
    </div>
</div>
