@aware(['fieldId', 'fieldDescribedBy', 'fieldInvalid'])
@php
    $controlId = ($id !== '' && $id !== null) ? $id : ($fieldId ?? '');

    if ($controlId !== '') {
        $attr['id'] = $controlId;
    }

    if (! empty($fieldDescribedBy)) {
        $attr['aria-describedby'] = $fieldDescribedBy;
    }

    if (! empty($fieldInvalid)) {
        $attr['aria-invalid'] = 'true';
    }

    $passwordAttr = $attr;
    unset($passwordAttr['type']);
@endphp
<div {!! $wrapperAttrHtml !!}>
    @if($leadingIconComponent)
        <div class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-input-icon contrast-more:text-contrast">
            <x-dynamic-component :component="$leadingIconComponent" class="size-5" aria-hidden="true" />
        </div>
    @endif

    @if($hasPasswordToggle)
        <div x-data="{ showPassword: false }" class="contents">
            <input
                x-bind:type="showPassword ? 'text' : 'password'"
                {!! $attributes->merge($passwordAttr) !!}
            >
            <button
                type="button"
                x-on:click="showPassword = !showPassword"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-input-icon contrast-more:text-contrast"
                aria-label="{{ __('Toggle password visibility', 'sleak') }}"
            >
                <x-heroicon-o-eye x-show="!showPassword" class="size-5" />
                <x-heroicon-o-eye-slash x-show="showPassword" class="size-5" />
            </button>
        </div>
    @elseif($hasMask)
        <div x-data class="contents">
            <input {!! $attributes->merge($attr) !!} x-mask="{{ $mask }}">
        </div>
    @else
        <input {!! $attributes->merge($attr) !!}>
    @endif

    @if($trailingIconComponent && !$hasPasswordToggle)
        <div class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-input-icon contrast-more:text-contrast">
            <x-dynamic-component :component="$trailingIconComponent" class="size-5" aria-hidden="true" />
        </div>
    @endif
</div>
