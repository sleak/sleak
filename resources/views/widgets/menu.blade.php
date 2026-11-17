@if ($menu)
    <ul class="flex flex-col gap-default">
        @foreach ($menu as $menuItem)
            <li>
                <x-ui.link size="sm" arrow="right" :link="['href' => $menuItem->url, 'title' => $menuItem->title, 'target' => $menuItem->target, 'rel' => $menuItem->xfn]">
                    {!! $menuItem->label !!}
                </x-ui.link>
            </li>
        @endforeach
    </ul>
@endif