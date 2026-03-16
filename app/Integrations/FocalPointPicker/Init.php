<?php

namespace App\Integrations\FocalPointPicker;

use Illuminate\Support\ServiceProvider;

class Init extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Integration runs regardless of plugin state
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (!function_exists('add_filter') || !self::isInstalled()) {
            return;
        }

        add_action('init', [$this, 'init'], 20);
    }

    /**
     * Run on init so translations are loaded (WP 6.7+ requires this).
     */
    public function init(): void
    {
        $this->disableAutoInjection();
        $this->registerRestApiField();
    }

    /**
     * Expose attachment focal point in REST API for block editor.
     *
     * @return void
     */
    protected function registerRestApiField(): void
    {
        if (!function_exists('register_rest_field')) {
            return;
        }

        register_rest_field('attachment', 'sleak_focal_point', [
            'get_callback' => function ($attachment) {
                $meta = get_post_meta($attachment['id'], 'focalpoint', true);
                
                if (!is_array($meta) || !isset($meta['left']) || !isset($meta['top'])) {
                    return null;
                }
                return [
                    'x' => (float) $meta['left'],
                    'y' => (float) $meta['top'],
                ];
            },
            'schema' => [
                'description' => __('Focal point from focal-point-picker plugin.', 'sleak'),
                'type' => ['object', 'null'],
                'context' => ['view', 'edit'],
                'properties' => [
                    'x' => ['type' => 'number'],
                    'y' => ['type' => 'number'],
                ],
            ],
        ]);
    }

    /**
     * Disable the plugin's auto-injection of focal-point-image class and CSS vars
     * on wp_get_attachment_image. We want full control via our own Image component.
     *
     * @return void
     */
    protected function disableAutoInjection(): void
    {
        if (!class_exists(\Hirasso\FocalPointPicker\FocalPointPicker::class)) {
            return;
        }

        remove_filter(
            'wp_get_attachment_image_attributes',
            [\Hirasso\FocalPointPicker\FocalPointPicker::class, 'wp_get_attachment_image_attributes'],
            10
        );
    }

    /**
     * Check if focal-point-picker plugin is installed and active.
     *
     * @return bool
     */
    public static function isInstalled(): bool
    {
        return function_exists('fcp_get_focalpoint');
    }
}
