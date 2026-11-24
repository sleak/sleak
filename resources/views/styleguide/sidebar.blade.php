<nav
    data-styleguide-nav
    data-scroll-spy
    data-scroll-spy-offset="96"
    data-scroll-spy-class="font-semibold text-primary"
    aria-label="{{ __('Components', 'sleak') }}"
    x-data="{ query: '' }"
    class="flex flex-col gap-default p-1"
>
    <x-forms.input
        type="search"
        size="sm"
        leading-icon="magnifying-glass"
        x-model="query"
        :placeholder="__('Find a component', 'sleak')"
        :aria-label="__('Find a component', 'sleak')"
    />

    <ul role="list" class="flex flex-col gap-default">
        @foreach ($catalog as $group)
            @php
                $haystack = strtolower($group['label'].' '.implode(' ', array_column($group['entries'], 'title')));
            @endphp
            <li data-filter="{{ $haystack }}" x-show="query === '' || $el.dataset.filter.includes(query.toLowerCase())" x-cloak>
                <p class="mb-subtle text-xs font-semibold uppercase tracking-wide text-muted">{{ $group['label'] }}</p>
                <ul role="list" class="flex flex-col gap-subtle">
                    @foreach ($group['entries'] as $entry)
                        <li data-filter="{{ strtolower($entry['title']) }}" x-show="query === '' || $el.dataset.filter.includes(query.toLowerCase())">
                            <a href="#{{ $entry['id'] }}" class="text-sm text-secondary">{{ $entry['title'] }}</a>
                            @if ($entry['examples'])
                                <ul data-nested role="list" class="mt-subtle flex flex-col gap-subtle border-l border-border-subtle pl-3">
                                    @foreach ($entry['examples'] as $example)
                                        <li>
                                            <a href="#{{ $example['id'] }}" class="text-sm text-muted">{{ $example['title'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>
</nav>
