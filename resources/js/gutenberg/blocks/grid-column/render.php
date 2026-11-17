<?php

use Illuminate\Support\Facades\Blade;

// Map verticalAlign to align for component compatibility
$align = $attributes['verticalAlign'] ?? false;

// Handle empty string for order (block.json default is empty string)
$order = !empty($attributes['order']) ? $attributes['order'] : null;
$orderSm = !empty($attributes['orderSm']) ? $attributes['orderSm'] : null;
$orderMd = !empty($attributes['orderMd']) ? $attributes['orderMd'] : null;
$orderLg = !empty($attributes['orderLg']) ? $attributes['orderLg'] : null;
$orderXl = !empty($attributes['orderXl']) ? $attributes['orderXl'] : null;

echo Blade::render('
    <x-organizers.grid-column
        :size="$attributes->size ?? null"
        :size-sm="$attributes->sizeSm ?? null"
        :size-md="$attributes->sizeMd ?? null"
        :size-lg="$attributes->sizeLg ?? null"
        :size-xl="$attributes->sizeXl ?? null"
        :start="$attributes->start ?? null"
        :start-sm="$attributes->startSm ?? null"
        :start-md="$attributes->startMd ?? null"
        :start-lg="$attributes->startLg ?? null"
        :start-xl="$attributes->startXl ?? null"
        :order="$order ?? null"
        :order-sm="$orderSm ?? null"
        :order-md="$orderMd ?? null"
        :order-lg="$orderLg ?? null"
        :order-xl="$orderXl ?? null"
        :vertical-spacing="$attributes->verticalSpacing ?? \'default\'"
        :no-vertical-spacing="$attributes->noVerticalSpacing ?? false"
        :align="$align ?? false"
        :justify="$attributes->justify ?? false"
        :text-align="$attributes->textAlign ?? false"
        :relative="$attributes->relative ?? false"
        :class="$attributes->className ?? false"
    >
        {!! $content !!}
    </x-organizers.grid-column>
    ', 
    [
        'attributes' => (object) $attributes, 
        'content' => $content,
        'align' => $align,
        'order' => $order,
        'orderSm' => $orderSm,
        'orderMd' => $orderMd,
        'orderLg' => $orderLg,
        'orderXl' => $orderXl
    ]
);