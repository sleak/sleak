@if ($menu)
    <div class="flex flex-col gap-3">
        @foreach ($menu as $menuItem)
            {{-- <x-ui.link :link="['href' => $menuItem->url, 'title' => $menuItem->title, 'target' => $menuItem->target, 'rel' => $menuItem->xfn]" underline="true">
                {{ $menuItem->label }}
            </x-ui.link> --}}

            <a href="{{ $menuItem->url }}" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">
                {{ $menuItem->label }}
            </a>
        @endforeach
    </div>
@endif