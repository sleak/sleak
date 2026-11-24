<?php

namespace App\PostTypes\Panels\Support;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class Init extends BaseServiceProvider
{
    /**
     * Print the panel shells in the footer.
     */
    public function boot(): void
    {
        add_action('wp_footer', function () {
            app(Renderer::class)->render();
        }, 5);
    }
}
