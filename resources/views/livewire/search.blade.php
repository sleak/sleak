<div class="relative" x-data="{ showResults: true }" x-on:click.outside="showResults = false" x-on:keydown.escape.window="showResults = false">
    <form wire:submit="search" class="flex gap-x-4 relative md:static">
        <label for="search" class="sr-only">{{ __('Search', 'sleak') }}</label>
        <div class="flex-auto static md:relative">
            <x-forms.label class="sr-only" for="s">{!! __('Search', 'sleak') !!}: </x-forms.label>
            <x-forms.input 
                wire:model.live="query"
                id="s"
                input-name="s"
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

    <div x-show="showResults && $wire.query" 
        x-transition:enter="transition ease-out duration-100" 
        x-transition:enter-start="opacity-0 scale-95" 
        x-transition:enter-end="opacity-100 scale-100" 
        x-transition:leave="transition ease-in duration-75" 
        x-transition:leave-start="opacity-100 scale-100" 
        x-transition:leave-end="opacity-0 scale-95"
        class="flex flex-col"
    >
        <div wire:loading>
            <div class="py-4 space-y-4">
                @for ($i = 0; $i < 3; $i++)
                    <x-content.media image-direction="right" alignment="start" size="xs">
                        <x-slot name="image">
                            <div class="w-full aspect-1/1 bg-gray-200 rounded animate-pulse"></div>
                        </x-slot>

                        <div class="space-y-2">
                            <div class="h-5 bg-gray-200 rounded animate-pulse w-3/4"></div>
                            <div class="h-4 bg-gray-200 rounded animate-pulse w-1/2"></div>
                            <div class="h-4 bg-gray-200 rounded animate-pulse w-24"></div>
                        </div>
                    </x-content.media>

                    @if ($i < 4)
                        <hr class="my-4 border-gray-200">
                    @endif
                @endfor
            </div>
        </div>

        <div wire:loading.remove>
            @if ($query && $results && $results->isNotEmpty())
                <div class="py-4 space-y-4">
                    @foreach ($results as $result)
                        <x-content.media image-direction="right" alignment="center" size="xs" clickable>
                            <x-slot name="image">
                                @if($result['image'])
                                    {!! $result['image'] !!}
                                @else
                                    <div class="w-full aspect-1/1 bg-gray-200"></div>
                                @endif
                            </x-slot>

                            <div class="space-y-1">
                                <x-ui.heading :level="5" size="md">
                                    <a href="{{ $result['url'] }}" class="after:absolute after:inset-0 after:z-30">
                                        {!! $result['title'] !!}
                                    </a>
                                </x-ui.heading>
                                
                                @if($result['excerpt'])
                                    <p class="text-gray-700 line-clamp-1">{!! $result['excerpt'] !!}</p>
                                @endif

                                <x-ui.link :link="['href' => $result['url']]" arrow="right" theme-color="primary">
                                    {!! __('Read More', 'sleak') !!}
                                </x-ui.link>
                            </div>
                        </x-content.media>

                        @if (!$loop->last)
                            <hr class="my-4 border-gray-200">
                        @endif
                    @endforeach
                </div>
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
