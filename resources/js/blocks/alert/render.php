<?php

use Illuminate\Support\Facades\Blade;

echo Blade::render('
    <x-ui.alert
        :type="$attributes->themeColor ?? \'\'"
        :class="$attributes->className ?? \'\'"
    >
        {!! $content !!}
    </x-ui.alert>
    ', 
    ['attributes' => (object) $attributes, 'content' => $content]
);