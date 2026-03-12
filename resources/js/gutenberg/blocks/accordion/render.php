<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-organizers.accordion
        :single="$attributes->single ?? false"
        :class="$attributes->className ?? \'\'"
    >
        {!! $content !!}
    </x-organizers.accordion>
    ', 
    [
        'attributes' => (object) $attributes,
        'content' => $content,
    ]
);

