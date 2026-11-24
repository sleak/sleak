@props(['title' => null, 'id' => null])

<div {{ $attributes->class('flex flex-col gap-relaxed rounded-large border border-border-subtle bg-page p-8') }}>
    @if ($title)
        <h3 @if ($id) id="{{ $id }}" @endif class="scroll-mt-28 text-heading-sm text-primary">{{ $title }}</h3>
    @endif

    {{ $slot }}
</div>
