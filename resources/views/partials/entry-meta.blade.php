<div class="flex flex-wrap items-center gap-6 text-sm text-gray-600">
    <div class="flex items-center gap-2">
        <x-heroicon-o-calendar class="size-5 text-gray-500" />

        <time class="dt-published flex flex-col leading-tight" datetime="{!! $entity->date_gmt !!}">
            <span class="font-medium text-gray-900">{!! $entity->date_formatted !!}</span>
        </time>
    </div>

    <div class="w-px h-4 bg-gray-200"></div>

    <div class="flex items-center gap-3">
        <span class="p-author h-card inline-flex items-center gap-2">
            <span class="inline-flex size-6 overflow-hidden rounded-full ring-1 ring-gray-200">
                {!! $entity->authorAvatar(['class' => 'size-full object-cover']) !!}
            </span>

            <span class="font-medium text-gray-900">{!! $entity->authorDisplayName() !!}</span>
        </span>
    </div>
</div>
