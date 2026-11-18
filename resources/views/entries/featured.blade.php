<x-content.card :element="$element ?? 'div'" clickable>
    <x-slot name="image">
        @if($entity->hasImage())
            <x-content.image :id="$entity->thumbnail_id" size="large" aspect-ratio="3/1" figure-class="w-full" show-caption="false" />
        @else
            <div class="w-full aspect-3/1 bg-muted flex items-center justify-center">
                <x-ui.icon size="xl">
                    <x-heroicon-o-photo/>
                </x-ui.icon>
            </div>
        @endif
    </x-slot>

    <div class="space-y-default">
        <x-ui.heading element="div" size="heading-lg" class="entry-title">
            <a href="{{ $entity->permalink() }}" class="after:absolute after:inset-0 after:z-20 after:rounded-large underline-offset-3 hover:underline focus-visible:outline-none focus-visible:underline focus-visible:after:ring-2 focus-visible:after:ring-inset focus-visible:after:ring-accent">
                {!! ($customTitle ?? $custom_title ?? null) ?: e($entity->title) !!}
            </a>
        </x-ui.heading>

        @if($entity->type === 'post')
            @include('partials.entry-meta', ['entity' => $entity])
        @endif

        @if(($customExcerpt ?? $custom_excerpt ?? null) || $entity->excerpt)
            <p class="line-clamp-4">{!! ($customExcerpt ?? $custom_excerpt ?? null) ?: $entity->excerpt !!}</p>
        @endif
    </div>
</x-content.card>
