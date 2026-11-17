<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-organizers.buttons
        :wrap="$attributes->wrap ?? true"
        :gap="$attributes->gap ?? \'default\'"
        :vertical-align="$attributes->verticalAlign ?? \'center\'"
        :justify="$attributes->justify ?? null"
        :class="$attributes->className ?? false"
    >
        {!! $content !!}
    </x-organizers.buttons>
    ',
    ['attributes' => (object) $attributes, 'content' => $content]
);
