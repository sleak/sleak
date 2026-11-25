<?php

namespace App\Integrations\Parity;

use App\PostTypes\Panels\Support\Link;
use App\Integrations\FocalPointPicker\FocalPoint;
use Sleak\Parity\Facades\Parity;

class Transforms
{
    public static function register(): void
    {
        Parity::transforms()->register('imageUrl', function ($value) {
            if (is_numeric($value) && function_exists('App\getImageSrcFromId')) {
                return \App\getImageSrcFromId((int) $value, '2048x2048');
            }

            if (is_string($value) && $value !== '') {
                return esc_url($value);
            }

            return null;
        });

        Parity::transforms()->register('focalPoint', function ($value) {
            if (is_numeric($value) && class_exists(FocalPoint::class)) {
                return FocalPoint::getCssPosition((int) $value);
            }

            if (is_string($value) && $value !== '') {
                return $value;
            }

            return null;
        });

        Parity::transforms()->register('panelOpen', function ($value) {
            return Link::clickExpression($value);
        });
    }
}
