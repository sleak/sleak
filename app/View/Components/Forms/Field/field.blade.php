<div class="flex flex-col gap-subtle" @if($fieldInvalid) data-invalid @endif>
    @if($label !== '')
        <x-forms.label :for="$fieldId" :optional="$optional && ! $required">
            {{ $label }}
        </x-forms.label>
    @endif

    {{ $slot }}

    @if($hint !== '')
        <p id="{{ $fieldId }}-hint" class="text-sm text-muted">{{ $hint }}</p>
    @endif

    @if($fieldInvalid)
        <p id="{{ $fieldId }}-error" class="text-sm text-brand-error-deep">{{ $error }}</p>
    @endif
</div>
