<div class="w-full flex flex-col gap-subtle">
    @if($label)
        <x-forms.label for="{{ $uniqueId }}">
            {!! $label !!}
        </x-forms.label>
    @endif

    <div {!! $wrapperAttrHtml !!}>
        <select {{ $attributes->merge($attr) }}>
            @if($placeholder && !$multiple)
                <option value="" disabled {{ $value === null || $value === '' ? 'selected' : '' }}>
                    {{ $placeholder }}
                </option>
            @endif

            @foreach($options as $option)
                @php
                    $optionValue = $option['value'] ?? $option['label'] ?? '';
                    $optionLabel = $option['label'] ?? $option['value'] ?? '';
                    $isSelected = false;

                    if ($multiple) {
                        $isSelected = is_array($value) && in_array($optionValue, $value);
                    } else {
                        $isSelected = $value === $optionValue || (string)$value === (string)$optionValue;
                    }
                @endphp
                <option value="{{ $optionValue }}" {{ $isSelected ? 'selected' : '' }}>
                    {{ $optionLabel }}
                </option>
            @endforeach
        </select>

        @if(!$multiple)
            <div class="absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-muted contrast-more:text-contrast">
                <x-heroicon-o-chevron-down class="size-5" aria-hidden="true" />
            </div>
        @endif
    </div>
</div>

@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-interface {{ $state === 'error' ? 'text-brand-error-deep' : 'text-brand-success-deep' }}">
        {!! $message !!}
    </p>
@endif

