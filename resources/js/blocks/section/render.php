<?php

use Illuminate\Support\Facades\Blade;

$darkClass = !empty($attributes['dark']) ? 'alternate' : '';
$themeClass = !empty($attributes['theme']) ? $attributes['theme'] : '';

echo Blade::render('
    <x-organizers.section
        :theme-color="$attributes->themeColor ?? null"
        :size="$attributes->size ?? null"
        :full-height="$attributes->fullHeight ?? false"
        :full-height-respect-header="$attributes->fullHeightRespectHeader ?? false"
        :min-height="$attributes->minHeight ?? null"
        :min-height-sm="$attributes->minHeightSm ?? null"
        :min-height-md="$attributes->minHeightMd ?? null"
        :min-height-lg="$attributes->minHeightLg ?? null"
        :min-height-xl="$attributes->minHeightXl ?? null"
        :justify="$attributes->justify ?? null"
        :vertical-align="$attributes->verticalAlign ?? null"
        :background-image="$attributes->backgroundImage ?? null"
        :background-position="$attributes->backgroundPosition ?? null"
        :background-size="$attributes->backgroundSize ?? \'cover\'"
        :background-repeat="$attributes->backgroundRepeat ?? \'no-repeat\'"
        :overlay="$attributes->overlay ?? false"
        :align="$attributes->align ?? \'boxed\'"
        :id="$attributes->id ?? null"
    >
        <x-organizers.container
            :vertical-spacing="$attributes->verticalSpacing ?? 4"
            :no-vertical-spacing="$attributes->noVerticalSpacing ?? false"
            :size="$attributes->containerSize ?? null"
            :text-align="$attributes->textAlign ?? null"
            :no-horizontal-padding="$attributes->noHorizontalPadding ?? false"
            class="relative z-10 ' . $darkClass . ' ' . $themeClass . '"
        >
            {!! $content !!}
        </x-organizers.container>
    </x-organizers.section>
    ', 
    ['attributes' => (object) $attributes, 'content' => $content]
);