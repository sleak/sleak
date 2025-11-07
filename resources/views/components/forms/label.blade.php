<label {!! $attributes->merge($attr) !!}>
    {!! $slot !!}
    
    @if($optional)
        <span class="text-gray-500 text-xs ml-1">({!! __('Optional', 'sleak') !!})</span>
    @endif
</label>

