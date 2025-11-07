<div
    x-data="accordion({ single: {{ $single ? 'true' : 'false' }} })"
    x-init="init('{{ $id }}')"
    {!! $attributes->merge($attr) !!}
>
    {!! $slot !!}
</div>

