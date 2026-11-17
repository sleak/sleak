<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-organizers.half-container
        :size="$attributes->size ?? \'page\'"
        :align="$attributes->align ?? \'left\'"
        :text-align="$attributes->textAlign ?? null"
        :vertical-spacing="$attributes->verticalSpacing ?? \'relaxed\'"
        :no-vertical-spacing="$attributes->noVerticalSpacing ?? false"
        :class="$attributes->className ?? false"
    >
        {!! $content !!}
    </x-organizers.half-container>
    ', 
    ['attributes' => (object) $attributes, 'content' => $content]
);
