<?php

namespace App\Integrations\AdvancedCustomFields;

use App\Integrations\AdvancedCustomFields\Console\Commands\BlockMakeCommand;
use App\Integrations\AdvancedCustomFields\Console\Commands\FieldMakeCommand;
use App\Integrations\AdvancedCustomFields\Console\Commands\OptionsMakeCommand;
use App\Integrations\AdvancedCustomFields\Console\Commands\PartialMakeCommand;
use App\Integrations\AdvancedCustomFields\Console\Commands\WidgetMakeCommand;
use App\Integrations\AdvancedCustomFields\FieldTypes\SvgPicker\SvgPicker;
use App\Integrations\AdvancedCustomFields\FieldTypes\SvgPicker\Fields\FieldSvgPicker;
use App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker\ThemeColorPicker;
use App\Integrations\AdvancedCustomFields\FieldTypes\ThemeColorPicker\Fields\FieldThemeColorPicker;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Illuminate\Support\Str;

class Init extends BaseServiceProvider
{
    /**
     * Track if custom fields have been registered to prevent duplicate registration.
     *
     * @var bool
     */
    protected static $customFieldsRegistered = false;

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Don't register if ACF Pro is not installed
        if (!static::isInstalled()) {
            return;
        }

        // Register custom ACF Composer classes BEFORE ACF Composer boots
        // This ensures they're registered when ACF Composer processes composers
        $this->registerAcfComposerClasses();

        // Register custom ACF field types
        $this->registerCustomFieldTypes();

        // Remove the ACF admin screen because all the field management is handled by ACF Composer & ACF Builder
        $this->removeAcfAdminScreen();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Override ACF Composer commands with custom namespace
        if ($this->app->runningInConsole()) {
            $this->commands([
                BlockMakeCommand::class,
                FieldMakeCommand::class,
                OptionsMakeCommand::class,
                PartialMakeCommand::class,
                WidgetMakeCommand::class,
            ]);
        }
    }

    /**
     * Register custom ACF field types.
     *
     * @return void
     */
    protected function registerCustomFieldTypes(): void
    {
        if (!function_exists('add_action')) {
            return;
        }

        if (! is_admin()) {
            return;
        }

        add_action('acf/include_field_types', function () {
            $svgPicker = $this->app->make(SvgPicker::class);
            $this->app->make(FieldSvgPicker::class, ['settings' => $svgPicker->settings]);

            $themeColorPicker = $this->app->make(ThemeColorPicker::class);
            $this->app->make(FieldThemeColorPicker::class, ['settings' => $themeColorPicker->settings]);
        }, 15);
    }

    /**
     * Remove the ACF admin screen because all field management is handled by ACF Composer & ACF Builder.
     *
     * @return void
     */
    protected function removeAcfAdminScreen(): void
    {
        if (!function_exists('add_action')) {
            return;
        }

        // Remove ACF field group menu from admin
        add_action('admin_menu', function () {
            remove_menu_page('edit.php?post_type=acf-field-group');
        }, 99);

        // Redirect if user tries to access ACF field group pages directly
        add_action('current_screen', function () {
            $screen = get_current_screen();
            
            if (!$screen || $screen->post_type !== 'acf-field-group') {
                return;
            }

            // Redirect to admin dashboard
            wp_safe_redirect(admin_url());
            exit;
        });
    }

    /**
     * Register custom ACF Composer classes from the Integrations directory.
     * Registers all types: Fields, Blocks, Widgets, Options
     *
     * @return void
     */
    protected function registerAcfComposerClasses(): void
    {
        // Prevent duplicate registration
        if (self::$customFieldsRegistered) {
            return;
        }

        if (!class_exists('Log1x\AcfComposer\AcfComposer')) {
            return;
        }

        $acfComposer = $this->app->make('AcfComposer');
        $integrationPath = app_path('Integrations/AdvancedCustomFields');
        
        if (!is_dir($integrationPath)) {
            return;
        }

        $appPath = app_path();
        $namespace = $this->app->getNamespace();
        
        // ACF Composer types to look for
        $acfTypes = ['Fields', 'Blocks', 'Widgets', 'Options'];
        
        // Check if our custom path is already registered
        $paths = $acfComposer->paths();
        $customPathRegistered = false;
        
        foreach ($paths as $registeredPath => $classes) {
            if (strpos($registeredPath, 'Integrations/AdvancedCustomFields') !== false || 
                strpos($registeredPath, 'Integrations'.DIRECTORY_SEPARATOR.'AdvancedCustomFields') !== false) {
                $customPathRegistered = true;
                break;
            }
        }

        if (!$customPathRegistered) {
            // Scan for each ACF type directory
            foreach ($acfTypes as $type) {
                $typePath = $integrationPath . DIRECTORY_SEPARATOR . $type;
                
                if (!is_dir($typePath)) {
                    continue;
                }

                // Recursively scan for PHP files in the type directory
                $finder = new \Symfony\Component\Finder\Finder();
                $finder->files()->in($typePath)->name('*.php')->sortByName();
                
                foreach ($finder as $file) {
                    $relativePath = str_replace(
                        Str::finish($appPath, DIRECTORY_SEPARATOR),
                        '',
                        $file->getPathname()
                    );
                    
                    // Build namespace: App\Integrations\AdvancedCustomFields\{Type}\...
                    $composer = $namespace . str_replace(
                        ['/', '.php'],
                        ['\\', ''],
                        $relativePath
                    );
                    
                    // Register the class
                    $acfComposer->register($composer, $namespace);
                }
            }
            
            // Mark as registered
            self::$customFieldsRegistered = true;
        }
    }

    /**
     * Check if ACF Pro is installed and active.
     *
     * @return bool
     */
    public static function isInstalled(): bool
    {
        return function_exists('acf') && defined('ACF_PRO') && ACF_PRO;
    }
}

