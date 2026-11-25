<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

$attributes = is_array($attributes) ? $attributes : [];
$context = isset($block) ? $block->context : [];
$faq = ! empty($context['sleak/accordionFaq']);
$boxed = array_key_exists('sleak/accordionBoxed', $context) ? (bool) $context['sleak/accordionBoxed'] : true;

echo Blade::render('
    <x-organizers.accordion-item
        :title="$title"
        :open="$open"
        :boxed="$boxed"
        :faq="$faq"
        :instance-id="$instanceId"
        :class="$className"
    >
        {!! $content !!}
    </x-organizers.accordion-item>
    ',
    [
        'title' => $attributes['title'] ?? '',
        'open' => $attributes['open'] ?? false,
        'boxed' => $boxed,
        'faq' => $faq,
        'instanceId' => $attributes['instanceId'] ?? (string) Str::uuid(),
        'className' => $attributes['className'] ?? '',
        'content' => $content,
    ]
);
