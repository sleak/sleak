@aware(['fieldId', 'fieldDescribedBy', 'fieldInvalid'])
@php($inputId = $controlId($fieldId ?? null))
<div {!! $wrapperAttr !!}>
    <div class="relative">
        <input {!! $attributes->merge($fieldAttributes($fieldId ?? null, $fieldDescribedBy ?? null, $fieldInvalid ?? false)) !!}>
        <div class="{{ $customClasses }}"></div>

        @if($type === 'checkbox')
            <x-heroicon-o-check class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[70%] h-[70%] text-on-brand pointer-events-none opacity-0 transition-opacity duration-200 peer-checked:opacity-100" stroke-width="3" aria-hidden="true" />
        @elseif($type === 'radio')
            <div class="absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-200 peer-checked:opacity-100 pointer-events-none">
                <div class="w-1/2 h-1/2 rounded-pill bg-page"></div>
            </div>
        @endif
    </div>

    @if($label !== '')
        <label @if($inputId !== '') for="{{ $inputId }}" @endif class="text-sm {{ $invalid || !empty($fieldInvalid) ? 'text-brand-error-deep' : 'text-secondary' }} {{ $disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }}">
            {{ $label }}
        </label>
    @endif
</div>
