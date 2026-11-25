@props(['title' => null, 'id' => null])

<div {{ $attributes->class('flex flex-col gap-relaxed') }}>
    @if ($title)
        <h3 @if ($id) id="{{ $id }}" @endif class="scroll-mt-28 text-heading-sm text-primary">{{ $title }}</h3>
    @endif

    {{ $slot }}
</div>
