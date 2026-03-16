<?php

use Illuminate\Support\Facades\Blade;

$attributes = is_array($attributes) ? $attributes : [];
$faq = isset($block) && isset($block->context['sleak/accordionFaq']) && $block->context['sleak/accordionFaq'];

echo Blade::render('
    <x-organizers.accordion-item
        :title="$title"
        :open="$open"
        :boxed="$boxed"
        :faq="$faq"
        :class="$className"
    >
        {!! $content !!}
    </x-organizers.accordion-item>
    ',
    [
        'title' => $attributes['title'] ?? '',
        'open' => $attributes['open'] ?? false,
        'boxed' => $attributes['boxed'] ?? true,
        'faq' => $faq,
        'className' => $attributes['className'] ?? '',
        'content' => $content,
    ]
);

