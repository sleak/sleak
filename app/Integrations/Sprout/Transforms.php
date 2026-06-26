<?php

namespace App\Integrations\Sprout;

use App\Integrations\FocalPointPicker\FocalPoint;
use Sprout\Facades\Sprout;

class Transforms
{
    public static function register(): void
    {
        Sprout::transforms()->register('imageUrl', function ($value) {
            if (is_numeric($value) && function_exists('App\getImageSrcFromId')) {
                return \App\getImageSrcFromId((int) $value, 'full');
            }

            if (is_string($value) && $value !== '') {
                return esc_url($value);
            }

            return null;
        });

        Sprout::transforms()->register('focalPoint', function ($value) {
            if (is_numeric($value) && class_exists(FocalPoint::class)) {
                return FocalPoint::getCssPosition((int) $value);
            }

            if (is_string($value) && $value !== '') {
                return $value;
            }

            return null;
        });
    }
}
