<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-organizers.accordion-item
        :title="$attributes->title ?? \'\'"
        :open="$attributes->open ?? false"
        :boxed="$attributes->boxed ?? true"
        :class="$attributes->className ?? \'\'"
    >
        {!! $content !!}
    </x-organizers.accordion-item>
    ', 
    [
        'attributes' => (object) $attributes,
        'content' => $content,
    ]
);

