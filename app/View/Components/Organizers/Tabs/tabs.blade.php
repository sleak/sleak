@if (!empty($tabs))
    <nav {!! $attributes->merge($attr) !!}>
        <div class="{{ $trackClasses }}">
            <div
                {!! parity_participant('tablist', 'tabs') !!}
                aria-label="{{ __('Tabs', 'sleak') }}"
                class="{{ $tablistClasses }}"
                data-pill-list
            >
                <span data-pill aria-hidden="true" class="{{ $indicatorClasses }}"></span>

                @foreach ($tabs as $tab)
                    @php
                        $selected = $tab['id'] === $activeTabId;
                    @endphp

                    <button
                        {!! parity_participant('option', 'tabs', $tab['id'], $selected) !!}
                        class="{{ $selected ? $tab['activeClasses'] : $tab['inactiveClasses'] }}"
                        data-press
                        data-parity-class-selected="{{ $tab['activeClasses'] }}"
                        data-parity-class-idle="{{ $tab['inactiveClasses'] }}"
                    >
                        @if(!empty($tab['iconHtml']))
                            <span class="flex size-4 shrink-0 items-center justify-center" aria-hidden="true">
                                {!! $tab['iconHtml'] !!}
                            </span>
                        @endif

                        <span>{{ $tab['label'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Only the panels. $content would repeat the schema's track, which the editor renders and this view draws above. --}}
        <div class="{{ $panelsClasses }}">
            {!! $slot !!}
        </div>
    </nav>
@endif
