@if ($menu)
    <div class="flex flex-col gap-3">
        @foreach ($menu as $menuItem)
            <x-ui.link size="sm" arrow="right" :link="['href' => $menuItem->url, 'title' => $menuItem->title, 'target' => $menuItem->target, 'rel' => $menuItem->xfn]">
                {!! $menuItem->label !!}
            </x-ui.link>
        @endforeach
    </div>
@endif