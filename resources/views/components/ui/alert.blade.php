<{{ $element }} {!! $attributes->merge($attr) !!}>
    <div class="flex items-start gap-x-3">
        <div class="{{ $iconColorClass }}">
            <x-dynamic-component :component="$iconComponent" class="size-7" />
        </div>

        <div class="{{ $textColorClass }}">
            {!! $message ?? $slot !!}
        </div>
    </div>
</{{ $element }}>
