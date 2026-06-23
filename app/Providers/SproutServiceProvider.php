<?php

namespace App\Providers;

use App\Services\IconService;
use Illuminate\Support\ServiceProvider;
use Sprout\Facades\Sprout;

/**
 * Theme integration for Sprout.
 *
 * Sprout auto-discovers components from app/View/Components and enqueues the
 * editor runtime. Use this provider to register transforms and extend editor
 * config for your theme.
 */
class SproutServiceProvider extends ServiceProvider
{
    public function boot(): void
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
            if (is_numeric($value) && class_exists(\App\Integrations\FocalPointPicker\FocalPoint::class)) {
                return \App\Integrations\FocalPointPicker\FocalPoint::getCssPosition((int) $value);
            }

            if (is_string($value) && $value !== '') {
                return $value;
            }

            return null;
        });

        add_filter('sprout/editor/config', function (array $config) {
            return array_merge($config, [
                'buttons' => config('components.buttons', []),
                'accordion' => config('components.accordion', []),
                'accordion-item' => config('components.accordion-item', []),
                'tabs' => config('components.tabs', []),
                'tab-item' => config('components.tab-item', []),
                'icons' => app(IconService::class)->getAllIcons(),
                'iconAjaxUrl' => admin_url('admin-ajax.php'),
                'iconAjaxNonce' => wp_create_nonce('icon_ajax'),
            ]);
        });
    }
}
