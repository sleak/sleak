<?php

use Illuminate\Support\Facades\Blade;

$attributes = is_array($attributes) ? $attributes : [];

echo Blade::render('
    <x-organizers.accordion
        :single="$single"
        :faq="$faq"
        :class="$className"
    >
        {!! $content !!}
    </x-organizers.accordion>
    ',
    [
        'single' => $attributes['single'] ?? false,
        'faq' => $attributes['faq'] ?? false,
        'className' => $attributes['className'] ?? '',
        'content' => $content,
    ]
);

