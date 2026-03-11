<div class="relative inline-block">
    <input {!! $attributes->merge($attr) !!}>
    <label {!! $buttonAttr !!}>
        @if (!$slot->isEmpty())
            {!! $slot !!}
        @else
            {!! $label !!}
        @endif
    </label>
</div>



