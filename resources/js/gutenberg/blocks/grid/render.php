<?php

use Illuminate\Support\Facades\Blade;

// Map verticalAlign to align for component compatibility
$align = $attributes['verticalAlign'] ?? null;

echo Blade::render('
    <x-organizers.grid
        :gap="$attributes->gap ?? \'relaxed\'"
        :gap-sm="$attributes->gapSm ?? false"
        :gap-md="$attributes->gapMd ?? false"
        :gap-lg="$attributes->gapLg ?? false"
        :gap-xl="$attributes->gapXl ?? false"
        :align="$align ?? false"
        :class="$attributes->className ?? false"
    >
        {!! $content !!}
    </x-organizers.grid>
    ', 
    [
        'attributes' => (object) $attributes, 
        'content' => $content,
        'align' => $align
    ]
);