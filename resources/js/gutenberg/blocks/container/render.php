<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-organizers.container
        :size="$attributes->size ?? \'page\'"
        :vertical-spacing="$attributes->verticalSpacing ?? \'relaxed\'"
        :no-vertical-spacing="$attributes->noVerticalSpacing ?? false"
        :no-horizontal-padding="$attributes->noHorizontalPadding ?? false"
        :fluid="$attributes->fluid ?? false"
        :text-align="$attributes->textAlign ?? null"
        :justify="$attributes->justify ?? null"
        :align="$attributes->align ?? null"
        :class="$attributes->className ?? false"
    >
        {!! $content !!}
    </x-organizers.container>
    ', 
    ['attributes' => (object) $attributes, 'content' => $content]
);

