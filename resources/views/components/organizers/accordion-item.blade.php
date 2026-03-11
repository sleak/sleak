@set($hasTriggerSlot, isset($trigger))

<div
    data-accordion-item
    x-init="registerItem('{{ $panelId }}', {{ $open ? 'true' : 'false' }})"
    {!! $attributes->merge($attr) !!}
>
    <button
        type="button"
        id="{{ $triggerId }}"
        class="{{ $triggerClasses }}"
        aria-controls="{{ $panelId }}"
        x-on:click="toggle('{{ $panelId }}')"
        x-bind:aria-expanded="isOpen('{{ $panelId }}') ? 'true' : 'false'"
        x-bind:class="{ '{{ $triggerActiveClasses }}': isOpen('{{ $panelId }}') }"
    >
        <span class="flex-1 text-left">
            @if($hasTriggerSlot)
                {{ $trigger }}
            @elseif($title)
                {{ $title }}
            @endif
        </span>

        <x-heroicon-o-chevron-down
            class="{{ $iconClasses }}"
            aria-hidden="true"
            x-bind:class="{ 'rotate-180': isOpen('{{ $panelId }}') }"
        />
    </button>

    <div
        id="{{ $panelId }}"
        role="region"
        aria-labelledby="{{ $triggerId }}"
        x-cloak
        x-show="isOpen('{{ $panelId }}')"
        x-collapse
        class="accordion-panel {{ $contentClasses }}"
    >
        <div class="{{ $contentInnerClasses }}">
            {{ $slot }}
        </div>
    </div>
</div>

