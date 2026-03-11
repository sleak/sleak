@if (! empty($items))
    <nav {!! $attributes->merge($attr) !!} id="on-page-navigation">
        <div class="progress-track">
            <div class="progress-handle"></div>
        </div>

        <ul role="list" class="flex flex-col space-y-0.5">
            @foreach ($items as $item)
                <li class="{{ $item->wrapperClasses }}">
                    <a {!! $item->linkAttributesHtml ?? '' !!}>
                        <span>{!! $item->label ?? $item->title ?? '' !!}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
