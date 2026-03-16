@if($category)
    <x-content.card :element="$element ?? 'div'" clickable stretch :theme-color="$category->color() ?? null">
        <x-slot name="image">
            @if($category->icon())
                <div class="absolute top-4 left-4">
                    <x-ui.icon type="boxed" size="sm" :theme="$category->color() ?? null">
                        <x-dynamic-component :component="$category->icon()" />
                    </x-ui.icon>
                </div>
            @endif

            @if($category->imageId())
                <x-content.image :id="$category->imageId()" size="large" aspect-ratio="2/1" figure-class="w-full h-55 overflow-hidden" />
            @else
                <div class="w-full aspect-2/1 bg-gray-200 flex items-center justify-center">
                    <x-ui.icon size="xl">
                        <x-far-image/>
                    </x-ui.icon>
                </div>
            @endif
        </x-slot>

        <div class="space-y-3">
            <p class="text-sm font-medium">
                {!! __('Category', 'sleak') !!}
            </p>

            <x-ui.heading :level="3" size="md" class="entry-title">
                <a href="{{ $category->permalink() }}" class="after:absolute after:inset-0 after:z-30">
                    {!! ($custom_title ?? null) ?: $category->name !!}
                </a>
            </x-ui.heading>

            @if(($custom_excerpt ?? null) || $category->description)
                <p class="line-clamp-3">{!! ($custom_excerpt ?? null) ?: $category->description !!}</p>
            @endif
        </div>
    </x-content.card>
@endif
