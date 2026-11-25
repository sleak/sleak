@aware(['fieldId' => null, 'fieldDescribedBy' => null, 'fieldInvalid' => false])

@php
    $controlId = $attributes->get('id') ?: $fieldId;
    $describedBy = $attributes->get('aria-describedby') ?: $fieldDescribedBy;
    $isInvalid = $invalid || $fieldInvalid;
@endphp

<label
    data-component="switch"
    x-data="switchControl"
    x-on:pointerdown="press($event)"
    x-on:pointerup="release()"
    x-on:pointerleave="release()"
    x-on:pointercancel="release()"
    x-on:keydown.space="press()"
    x-on:keyup.space="release()"
    {{ $attributes->class('inline-flex items-center gap-compact')->except(['id']) }}
>
    <input
        type="checkbox"
        role="switch"
        class="peer sr-only"
        @if ($controlId) id="{{ $controlId }}" @endif
        @if ($name !== '') name="{{ $name }}" @endif
        value="{{ $value }}"
        @checked($checked)
        @disabled($disabled)
        @if ($required) required @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($isInvalid) aria-invalid="true" @endif
    />
    
    <span data-switch-track class="{{ $trackClasses }} peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">
        <span data-switch-thumb class="absolute top-0.5 left-0.5 h-6 w-8 rounded-pill bg-page shadow-sm"></span>
    </span>

    @if ($label !== '')
        <span @class(['text-sm text-primary', 'opacity-50' => $disabled, 'text-brand-error-deep' => $isInvalid])>{{ $label }}</span>
    @endif
</label>
