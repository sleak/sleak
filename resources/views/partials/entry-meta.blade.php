<div class="flex flex-wrap items-center gap-6 text-sm text-gray-600">
    <div class="flex items-center gap-2">
        <x-ui.icon size="sm" class="text-gray-500">
            @svg('icons.news')
        </x-ui.icon>

        <time class="dt-published flex flex-col leading-tight" datetime="{{ get_post_time('c', true) }}">
            <span class="font-medium text-gray-900">{{ get_the_date() }}</span>
        </time>
    </div>

    <div class="w-px h-4 bg-gray-200"></div>

    <div class="flex items-center gap-3">
        <a href="{{ get_author_posts_url(get_the_author_meta('ID')) }}" class="p-author h-card inline-flex items-center gap-2">
            <span class="inline-flex size-6 overflow-hidden rounded-full ring-1 ring-gray-200">
                {!! get_avatar(get_the_author_meta('ID'), 64, '', get_the_author(), ['class' => 'size-full object-cover']) !!}
            </span>

            <span class="font-medium text-gray-900">{{ get_the_author() }}</span>
        </a>
    </div>
</div>
