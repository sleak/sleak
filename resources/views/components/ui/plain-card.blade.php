<{{ $element }} {!! $attributes->merge($attr) !!}>
    {!! $content !!}
    
    @isset($after)
        {!! $after !!}
    @endisset
</{{ $element }}>
