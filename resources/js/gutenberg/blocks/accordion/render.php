<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

$attributes = is_array($attributes) ? $attributes : [];

echo Blade::render('
    <x-organizers.accordion
        :single="$single"
        :faq="$faq"
        :boxed="$boxed"
        :instance-id="$instanceId"
        :class="$className"
    >
        {!! $content !!}
    </x-organizers.accordion>
    ',
    [
        'single' => $attributes['single'] ?? false,
        'faq' => $attributes['faq'] ?? false,
        'boxed' => $attributes['boxed'] ?? true,
        'instanceId' => $attributes['instanceId'] ?? (string) Str::uuid(),
        'className' => $attributes['className'] ?? '',
        'content' => $content,
    ]
);
