<?php

namespace App\Integrations\Sprout;

use Illuminate\Support\ServiceProvider;

class Init extends ServiceProvider
{
    public function boot(): void
    {
        Transforms::register();

        // Alpine (+ accordion/tabs) already boots in the Gutenberg canvas via
        // editor-iframe.js. Emit schema Alpine attrs so they run there.
        add_filter('sprout/editor/config', function (array $config): array {
            $config['editor'] = array_merge($config['editor'] ?? [], [
                'alpine' => 'emit',
            ]);

            return $config;
        });
    }
}
