<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-ui.plain-card
        :theme-color="$attributes->themeColor ?? null"
        :theme="$attributes->theme ?? null"
        :size="$attributes->size ?? \'md\'"
        :dark="$attributes->dark ?? false"
        :class="$attributes->className ?? null"
    >
        {!! $content !!}
    </x-ui.plain-card>
    ',
    [
        'attributes' => (object) $attributes,
        'content' => $content,
    ]
);

