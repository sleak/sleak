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
@endphp
<textarea {!! $attributes->merge($attr) !!}>{{ $value }}</textarea>
