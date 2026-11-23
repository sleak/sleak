<label {!! $attributes->merge($attr) !!}>
    {!! $slot !!}
    
    @if($optional)
        <span class="text-muted text-xs ml-1">({!! __('Optional', 'sleak') !!})</span>
    @endif
</label>

