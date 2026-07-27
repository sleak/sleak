@if (!empty($tabs))
    <nav {!! $attributes->merge($attr) !!}>
        <ul
            role="tablist"
            aria-label="{{ __('Tabs', 'sleak') }}"
            class="{{ $tablistClasses }}"
            x-on:keydown="handleKeydown($event)"
        >
            @foreach ($tabs as $tab)
                @php
                    $tabSlug = sanitize_title($tab['id']);
                    $tabButtonId = 'tab-' . $tabSlug;
                    $panelId = 'tab-panel-' . $tabSlug;
                @endphp

                <li
                    role="tab"
                    aria-selected="{{ $tab['id'] === $activeTabId ? 'true' : 'false' }}"
                    aria-controls="{{ $panelId }}"
                    tabindex="{{ $tab['id'] === $activeTabId ? '0' : '-1' }}"
                    x-bind:aria-selected="isActive('{{ addslashes($tab['id']) }}') ? 'true' : 'false'"
                    x-bind:tabindex="isActive('{{ addslashes($tab['id']) }}') ? '0' : '-1'"
                >
                    <button
                        id="{{ $tabButtonId }}"
                        type="button"
                        x-on:click="select('{{ addslashes($tab['id']) }}')"
                        x-on:focus="select('{{ addslashes($tab['id']) }}')"
                        x-bind:class="isActive('{{ addslashes($tab['id']) }}') ? '{{ addslashes($tab['activeClasses']) }}' : '{{ addslashes($tab['inactiveClasses']) }}'"
                    >
                        @if(!empty($tab['iconHtml']))
                            <span class="flex size-4 shrink-0 items-center justify-center" aria-hidden="true">
                                {!! $tab['iconHtml'] !!}
                            </span>
                        @endif

                        <span>{!! $tab['label'] !!}</span>
                    </button>
                </li>
            @endforeach
        </ul>

        {!! $content ?? $slot !!}
    </nav>
@endif
