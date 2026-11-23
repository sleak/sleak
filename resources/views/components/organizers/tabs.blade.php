@if (!empty($tabs))
    <nav {!! $attributes->merge($attr) !!}>
        <div
            {!! parity_participant('tablist', 'tabs') !!}
            aria-label="{{ __('Tabs', 'sleak') }}"
            class="{{ $tablistClasses }}"
        >
            @foreach ($tabs as $tab)
                @php
                    $selected = $tab['id'] === $activeTabId;
                @endphp

                <button
                    {!! parity_participant('option', 'tabs', $tab['id'], $selected) !!}
                    class="{{ $selected ? $tab['activeClasses'] : $tab['inactiveClasses'] }}"
                    data-parity-class-selected="{{ $tab['activeClasses'] }}"
                    data-parity-class-idle="{{ $tab['inactiveClasses'] }}"
                >
                    @if(!empty($tab['iconHtml']))
                        <span class="flex size-4 shrink-0 items-center justify-center" aria-hidden="true">
                            {!! $tab['iconHtml'] !!}
                        </span>
                    @endif

                    <span>{!! $tab['label'] !!}</span>
                </button>
            @endforeach
        </div>

        {!! $content ?? $slot !!}
    </nav>
@endif
