<?php

namespace App\Providers;

use Roots\Acorn\Sage\SageServiceProvider;
use App\Admin\Cleanup;
use App\Admin\Assets;
use App\Admin\IconAjax;

class AdminServiceProvider extends SageServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register admin services
        $this->app->singleton(Cleanup::class);
        $this->app->singleton(Assets::class);
        $this->app->singleton(IconAjax::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (config('admin.disable_comments', false)) {
            Cleanup::closeComments();
        }

        // Only boot admin services in admin context (including login, password reset, etc.)
        if (! is_admin() && ! $this->isLoginPage()) {
            return;
        }

        $this->app->make(Assets::class);
        $this->app->make(Cleanup::class);
        $this->app->make(IconAjax::class)->register();
    }

    /**
     * Check if we're on a WordPress login page.
     */
    private function isLoginPage(): bool
    {
        global $pagenow;
        
        // Check for login page and related pages
        $loginPages = [
            'wp-login.php',
            'wp-register.php',
            'wp-signup.php'
        ];
        
        return in_array($pagenow, $loginPages) || 
               (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'wp-login.php') !== false);
    }
}
