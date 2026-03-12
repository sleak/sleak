<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-organizers.half-container
        :size="$attributes->size ?? \'7xl\'"
        :align="$attributes->align ?? \'left\'"
        :text-align="$attributes->textAlign ?? null"
        :vertical-spacing="$attributes->verticalSpacing ?? 6"
        :no-vertical-spacing="$attributes->noVerticalSpacing ?? false"
        :class="$attributes->className ?? false"
    >
        {!! $content !!}
    </x-organizers.half-container>
    ', 
    ['attributes' => (object) $attributes, 'content' => $content]
);
