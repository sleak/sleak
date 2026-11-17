<div class="flex flex-wrap items-center gap-default text-interface text-muted">
    <div class="flex items-center gap-compact">
        <x-heroicon-o-calendar class="size-5 text-muted" />

        <time class="dt-published flex flex-col leading-tight" datetime="{!! $entity->date_gmt !!}">
            <span class="font-medium text-primary">{!! $entity->date_formatted !!}</span>
        </time>
    </div>

    <div class="w-px h-4 bg-muted"></div>

    <div class="flex items-center gap-default">
        <span class="p-author h-card inline-flex items-center gap-compact">
            <span class="inline-flex size-6 overflow-hidden rounded-pill ring-1 ring-border-subtle">
                {!! $entity->authorAvatar(['class' => 'size-full object-cover']) !!}
            </span>

            <span class="font-medium text-primary">{!! $entity->authorDisplayName() !!}</span>
        </span>
    </div>
</div>
