@if (!empty($tabs))
    <nav
        x-data="tabs({
            tabIds: {{ json_encode($tabIds) }},
            initial: {{ json_encode($activeTabId) }}
        })"
        x-init="init()"
        {!! $attributes->merge($attr) !!}
    >
        <ul {!! $tablistAttr !!} x-on:keydown="handleKeydown($event)">
            @foreach ($tabs as $tab)
                @set($tabSlug, sanitize_title($tab['id']))
                @set($tabButtonId, 'tab-' . $tabSlug)
                @set($panelId, 'tab-panel-' . $tabSlug)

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

        @if($slot->isNotEmpty())
            <div class="mt-4">
                {!! $slot !!}
            </div>
        @endif
    </nav>
@endif
