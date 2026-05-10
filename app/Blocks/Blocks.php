<?php

namespace App\Blocks;

use App\Abstracts\BaseComponent;
use App\Services\IconService;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\Finder\Finder;

class Blocks
{
    /**
     * The icon service instance.
     *
     * @var IconService
     */
    protected IconService $iconService;

    /**
     * Create a new Blocks instance.
     *
     * @param IconService $iconService
     */
    public function __construct(IconService $iconService)
    {
        $this->iconService = $iconService;

        if (! function_exists('add_action')) {
            return;
        }

        add_action('init', [$this, 'registerBlocks']);
        add_filter('block_editor_settings_all', [$this, 'blockEditorSettings']);
        add_action('admin_head', [$this, 'adminHead']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueScripts'], 100);
        add_action('block_categories_all', [$this, 'registerBlockCategory']);
        add_filter('allowed_block_types_all', [$this, 'filterAllowedBlocks'], 10, 2);
        
        $this->autoloadFilters();
    }

    /**
     * Register block types using block.json metadata from the theme's blocks directory.
     */
    public function registerBlocks()
    {
        $blocks_dir = get_template_directory() . '/resources/js/gutenberg/blocks';
        if (!is_dir($blocks_dir)) {
            return;
        }

        $block_folders = scandir($blocks_dir);

        foreach ($block_folders as $folder) {
            if ($folder === '.' || $folder === '..') {
                continue;
            }

            $block_json_path = $blocks_dir . '/' . $folder . '/block.json';

            if (file_exists($block_json_path)) {
                register_block_type($block_json_path);
            }
        }
    }

    /**
     * Inject styles into the block editor.
     *
     * @param array $settings
     * @return array
     */
    public function blockEditorSettings($settings)
    {
        $style = Vite::asset('resources/css/editor.css');
        $overrides = Vite::asset('resources/css/editor-overrides.scss');

        $settings['styles'][] = [
            'css' => "@import url('{$style}')",
        ];
        $settings['styles'][] = [
            'css' => "@import url('{$overrides}')",
        ];

        // Inject componentConfig + Alpine/carousel/slider into the iframed editor canvas.
        // The iframe has no access to wp_localize_script data. We inject config with
        // icons that have SVG pre-loaded so the sprite populates without wp/React.
        $iframeConfig = $this->getComponentConfig(true);
        $iframeConfigJson = wp_json_encode($iframeConfig);
        $inlineScript = sprintf(
            '<script>window.componentConfig=%s;</script>',
            $iframeConfigJson
        );

        $iframeScript = Vite::asset('resources/js/editor-iframe.js');
        $moduleScript = sprintf(
            '<script type="module" src="%s"></script>',
            esc_url($iframeScript)
        );

        if (isset($settings['__unstableResolvedAssets']['scripts'])) {
            $settings['__unstableResolvedAssets']['scripts'] .= $inlineScript . $moduleScript;
        }

        return $settings;
    }

    /**
     * Inject scripts into the block editor.
     *
     * @return void
     */
    public function adminHead()
    {
        if (! get_current_screen()?->is_block_editor()) {
            return;
        }
    
        if (! Vite::isRunningHot()) {
            $dependencies = json_decode(Vite::content('editor.deps.json'));
    
            foreach ($dependencies as $dependency) {
                if (! wp_script_is($dependency)) {
                    wp_enqueue_script($dependency);
                }
            }
        }
        
        // Output icon sprite container for Gutenberg editor
        echo '<svg hidden class="hidden" id="blade-icons-sprite"></svg>';
    }

    /**
     * Enqueue scripts for the block editor.
     *
     * @return void
     */
    public function enqueueScripts()
    {
        wp_enqueue_script('editor-js', Vite::asset('resources/js/editor.js'), ['wp-i18n'], null, true);
        wp_set_script_translations('editor-js', 'sleak', get_stylesheet_directory() . '/resources/lang/');

        wp_localize_script('editor-js', 'componentConfig', $this->getComponentConfig(false));
    }

    /**
     * Build componentConfig for block editor (parent) and iframe.
     *
     * @param bool $withIconSvg Include SVG markup for all icons. Use true for iframe (no wp/React).
     * @return array
     */
    protected function getComponentConfig(bool $withIconSvg = false): array
    {
        $this->preRegisterComponentConfigs();

        $icons = $withIconSvg
            ? $this->iconService->getAllIconsWithSvg()
            : $this->iconService->getAllIcons();

        $componentConfigs = apply_filters('sleak/component_configs', []);
        $legacyConfigs = [
            'buttons' => config('components.buttons', []),
            'accordion' => config('components.accordion', []),
            'accordion-item' => config('components.accordion-item', []),
            'tabs' => config('components.tabs', []),
            'tab-item' => config('components.tab-item', []),
        ];

        return array_merge([
            'common' => config('components.common', []),
            'icons' => $icons,
            'iconAjaxUrl' => admin_url('admin-ajax.php'),
            'iconAjaxNonce' => wp_create_nonce('icon_ajax'),
        ], $legacyConfigs, $componentConfigs);
    }

    /**
     * Register custom block category
     */
    public function registerBlockCategory($categories)
    {
        $categories[] = array(
            'slug'  => 'sleak',
            'title' => __('sleak', 'sleak')
        );

        return $categories;
    }

    /**
     * Filter allowed blocks
     *
     * @param bool|array $allowed_block_types Array of block type slugs, or boolean to enable/disable all.
     * @param \WP_Block_Editor_Context $block_editor_context The current block editor context.
     * @return array|bool
     */
    public function filterAllowedBlocks($allowed_block_types, $block_editor_context = null)
    {
        // Base allowed blocks
        $allowed = array(
            'core/block',
            'core/image',
            'core/paragraph',
            'core/heading',
            'core/quote',
            'core/list',
            'core/list-item',
            'core/embed',
            'core/video',
            'core/gallery',
            'core/table',
            'core/html',
            'core/separator',
            'core/spacer',
            'sleak/alert',
            'sleak/button',
            'sleak/link',
            'sleak/buttons',
            'sleak/icon',
            'sleak/stack',
            'sleak/row',
            'sleak/section',
            'sleak/grid',
            'sleak/grid-column',
            'sleak/container',
            'sleak/half-container',
            'sleak/accordion',
            'sleak/accordion-item',
            'sleak/tabs',
            'sleak/tab-item',
            'sleak/plain-card',
            'sleak/media',
            'sleak/image-card',
            'sleak/card',
            'acf/video',
            'acf/posts',
            'acf/image-gallery',
        );

        return $allowed;
    }

    /**
     * Auto-load block filter classes from app/Blocks/Filters/.
     *
     * @return void
     */
    protected function autoloadFilters(): void
    {
        $filtersPath = app_path('Blocks/Filters');

        if (!is_dir($filtersPath)) {
            return;
        }

        $namespace = app()->getNamespace();
        $finder = (new Finder())->files()->in($filtersPath)->name('*.php');

        foreach ($finder as $file) {
            $className = $namespace . trim(str_replace(
                [app_path(), DIRECTORY_SEPARATOR, '.php'],
                ['', '\\', ''],
                $file->getPathname()
            ), '\\');

            if (!class_exists($className)) {
                continue;
            }

            $reflection = new \ReflectionClass($className);
            if (!$reflection->isInstantiable()) {
                continue;
            }

            app()->make($className);
        }
    }

    /**
     * Pre-register component configs.
     *
     * @return void
     */
    protected function preRegisterComponentConfigs()
    {
        $componentsPath = app_path('View/Components');
        if (!is_dir($componentsPath)) {
            return;
        }

        $namespace = app()->getNamespace();
        $finder = (new Finder())->files()->in($componentsPath)->name('*.php');

        foreach ($finder as $file) {
            $className = $namespace . trim(str_replace(
                [app_path(), DIRECTORY_SEPARATOR, '.php'],
                ['', '\\', ''],
                $file->getPathname()
            ), '\\');

            if (!class_exists($className)) {
                continue;
            }

            $reflection = new \ReflectionClass($className);
            if (!$reflection->isSubclassOf(BaseComponent::class) || $reflection->isAbstract()) {
                continue;
            }

            try {
                $constructor = $reflection->getConstructor();
                
                if ($constructor === null) {
                    new $className();
                } else {
                    $args = [];

                    foreach ($constructor->getParameters() as $param) {
                        $args[] = $param->isDefaultValueAvailable() ? $param->getDefaultValue() : null;
                    }

                    new $className(...$args);
                }
            } catch (\Throwable $e) {
                continue;
            }
        }
    }
}
