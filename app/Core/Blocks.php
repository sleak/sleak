<?php

namespace App\Core;

use App\Abstracts\BaseComponent;
use App\PostTypes\Attachment;
use App\Services\IconService;
use Illuminate\Support\Facades\Blade;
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
        add_filter('admin_head', [$this, 'adminHead']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueScripts'], 100);
        add_action('block_categories_all', [$this, 'registerBlockCategory']);
        add_filter('allowed_block_types_all', [$this, 'filterAllowedBlocks'], 10, 2);
        add_filter('render_block_data', [$this, 'injectTabsBlockData'], 10, 2);
        add_filter('render_block', [$this, 'renderCoreImageBlock'], 10, 2);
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

        $settings['styles'][] = [
            'css' => "@import url('{$style}')",
        ];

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

        $dependencies = json_decode(Vite::content('editor.deps.json'));

        foreach ($dependencies as $dependency) {
            if (! wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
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
        $this->preRegisterComponentConfigs();

        wp_enqueue_script('editor-js', Vite::asset('resources/js/editor.js'), ['wp-i18n'], null, true);
        wp_set_script_translations('editor-js', 'sleak', get_stylesheet_directory() . '/resources/lang/');

        // Get icons metadata only (no SVG markup to avoid memory issues with thousands of Font Awesome icons)
        $icons = $this->iconService->getAllIcons();

        // Collect component configs via filter
        $componentConfigs = apply_filters('sleak/component_configs', []);
        
        // Legacy config files (for non-DSL components)
        $legacyConfigs = [
            'buttons' => config('components.buttons', []),
            'accordion' => config('components.accordion', []),
            'accordion-item' => config('components.accordion-item', []),
            'tabs' => config('components.tabs', []),
            'tab-item' => config('components.tab-item', []),
        ];

        wp_localize_script('editor-js', 'componentConfig', array_merge([
            'common' => config('components.common', []),
            'icons' => $icons,
            'iconAjaxUrl' => admin_url('admin-ajax.php'),
            'iconAjaxNonce' => wp_create_nonce('icon_ajax'),
        ], $legacyConfigs, $componentConfigs));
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
            'core/group',
            'core/html',
            'core/separator',
            'core/spacer',
            'sleak/alert',
            'sleak/button',
            'sleak/buttons',
            'sleak/icon',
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
            'acf/video',
            'acf/posts',
            'acf/image-gallery',
        );

        return $allowed;
    }

    /**
     * Inject tab metadata from inner blocks into sleak/tabs block attributes.
     *
     * @param array $parsed_block The parsed block data.
     * @param array $source_block  The source block instance.
     * @return array
     */
    public function injectTabsBlockData($parsed_block, $source_block)
    {
        if (($parsed_block['blockName'] ?? '') !== 'sleak/tabs') {
            return $parsed_block;
        }

        $tabs = [];
        $index = 0;
        foreach ($parsed_block['innerBlocks'] ?? [] as $inner) {
            if (($inner['blockName'] ?? '') === 'sleak/tab-item') {
                $attrs = $inner['attrs'] ?? [];
                $id = $attrs['id'] ?? '';
                $label = $attrs['label'] ?? '';
                $index++;
                $resolvedId = $id ?: ($label ? sanitize_title($label) : 'tab-' . $index);
                $resolvedLabel = $label ?: ($id ?: sprintf(__('Flik %d', 'sleak'), $index));
                $tabs[] = [
                    'id' => $resolvedId,
                    'label' => $resolvedLabel,
                ];
            }
        }

        $parsed_block['attrs'] = $parsed_block['attrs'] ?? [];
        $parsed_block['attrs']['_tabsArray'] = $tabs;

        return $parsed_block;
    }

    /**
     * Render core/image block through the theme's Image component.
     *
     * @param string $content The block content.
     * @param array $block The full block, including name and attributes.
     * @return string
     */
    public function renderCoreImageBlock(string $content, array $block): string
    {
        if (($block['blockName'] ?? '') !== 'core/image') {
            return $content;
        }

        $attrs = $block['attrs'] ?? [];
        $id = isset($attrs['id']) ? (int) $attrs['id'] : null;
        $url = $attrs['url'] ?? null;
        $alt = $attrs['alt'] ?? null;
        $focalPoint = $attrs['focalPoint'] ?? null;
        $caption = $this->resolveCoreImageCaption($attrs, $content);
        $sizeSlug = $attrs['sizeSlug'] ?? 'large';
        $align = $attrs['align'] ?? null;
        $className = $attrs['className'] ?? '';
        $aspectRatio = $this->mapCoreImageAspectRatio($attrs['aspectRatio'] ?? null);

        $link = $this->buildCoreImageLink($attrs, $id, $content);

        $figureClass = trim(implode(' ', array_filter([
            $align ? "align{$align}" : '',
            $className,
        ])));

        $rounded = str_contains($figureClass, 'is-style-rounded');

        return Blade::render(
            '<x-content.image
                :id="$id"
                :url="$url"
                :alt="$alt"
                :focal-point="$focalPoint"
                :size="$sizeSlug"
                :aspect-ratio="$aspectRatio"
                :caption="$caption"
                :link="$link"
                :figure-class="$figureClass ?: null"
                :rounded="$rounded"
            />',
            [
                'id' => $id,
                'url' => $url,
                'alt' => $alt,
                'focalPoint' => $focalPoint,
                'sizeSlug' => $sizeSlug,
                'aspectRatio' => $aspectRatio,
                'caption' => $caption,
                'link' => $link,
                'figureClass' => $figureClass ?: null,
                'rounded' => $rounded,
            ]
        );
    }

    /**
     * Resolve caption for core/image block.
     *
     * Caption has source "rich-text" and may not be in attrs during render_block.
     * Fall back to parsing from block content when missing.
     *
     * @param array $attrs Block attributes
     * @param string $content Rendered block content (to parse caption from when attrs lack it)
     * @return string|null Sanitized caption HTML or null
     */
    protected function resolveCoreImageCaption(array $attrs, string $content): ?string
    {
        $caption = $attrs['caption'] ?? null;

        if (is_array($caption)) {
            $caption = $this->richTextArrayToHtml($caption);
        }

        if ($caption === null || $caption === '') {
            $caption = $this->parseCaptionFromContent($content);
        }

        $caption = $caption ? trim((string) $caption) : null;

        if ($caption === null || $caption === '') {
            return null;
        }

        return wp_kses_post($caption);
    }

    /**
     * Convert rich-text attribute array to HTML string.
     *
     * @param array $value Rich-text structure (nested arrays with type, props, children)
     * @return string
     */
    protected function richTextArrayToHtml(array $value): string
    {
        $html = '';
        foreach ($value as $node) {
            if (is_string($node)) {
                $html .= esc_html($node);
                continue;
            }
            if (! is_array($node)) {
                continue;
            }
            $type = $node['type'] ?? 'span';
            $props = $node['props'] ?? [];
            $children = $props['children'] ?? $node['children'] ?? [];
            $childHtml = is_array($children) ? $this->richTextArrayToHtml($children) : esc_html((string) $children);
            $tag = in_array(strtolower($type), ['p', 'strong', 'em', 's', 'a', 'br', 'code', 'sub', 'sup'], true) ? $type : 'span';
            if ($tag === 'br') {
                $html .= '<br>';
            } elseif ($tag === 'a') {
                $href = $props['href'] ?? '';
                $html .= '<a href="' . esc_url($href) . '">' . $childHtml . '</a>';
            } else {
                $html .= '<' . $tag . '>' . $childHtml . '</' . $tag . '>';
            }
        }
        return $html;
    }

    /**
     * Parse caption from block content (figcaption element).
     *
     * @param string $content Block HTML content
     * @return string|null Inner HTML of figcaption or null
     */
    protected function parseCaptionFromContent(string $content): ?string
    {
        if ($content === '' || ! preg_match('/<figcaption[^>]*>(.*?)<\/figcaption>/is', $content, $m)) {
            return null;
        }
        return trim($m[1]);
    }

    /**
     * Map core/image aspectRatio attribute for Image component.
     *
     * Passes through Gutenberg values: auto, 1, 4/3, 3/4, 3/2, 2/3, 16/9, 9/16.
     * Filters out empty, original, and custom (custom would need width/height).
     *
     * @param string|null $aspectRatio Gutenberg aspect ratio (e.g. "auto", "1", "4/3", "16/9")
     * @return string|null
     */
    protected function mapCoreImageAspectRatio(?string $aspectRatio): ?string
    {
        if ($aspectRatio === null || $aspectRatio === '' || $aspectRatio === 'original' || $aspectRatio === 'custom') {
            return null;
        }

        return $aspectRatio;
    }

    /**
     * Build link array from core/image block attributes.
     *
     * Attributes with source "attribute" (href, linkTarget, rel) may not be in $attrs
     * during render_block - fall back to parsing them from the block content.
     *
     * @param array $attrs Block attributes
     * @param int|null $attachmentId Attachment ID for linkDestination=attachment
     * @param string $content Rendered block content (to parse link from when attrs lack it)
     * @return array|null
     */
    protected function buildCoreImageLink(array $attrs, ?int $attachmentId, string $content = ''): ?array
    {
        $linkDestination = $attrs['linkDestination'] ?? 'none';
        $href = $attrs['href'] ?? null;
        $linkTarget = $attrs['linkTarget'] ?? null;
        $rel = $attrs['rel'] ?? null;
        $title = $attrs['title'] ?? null;

        $link = [
            'href' => null,
            'title' => $title,
            'target' => $linkTarget,
            'rel' => $rel,
        ];

        if ($linkDestination === 'custom' && $href) {
            $link['href'] = $href;
        } elseif (($linkDestination === 'attachment' || $linkDestination === 'media') && $attachmentId) {
            $attachment = Attachment::find($attachmentId);
            if ($attachment) {
                $link['href'] = $linkDestination === 'attachment'
                    ? $attachment->attachmentPageUrl()
                    : $attachment->url();
            }
        }

        if (empty($link['href']) && $content !== '' && preg_match('/<a\s[^>]*href=["\']([^"\']+)["\'][^>]*>/i', $content, $m)) {
            $link['href'] = $m[1];
            if (empty($link['target']) && preg_match('/<a\s[^>]*target=["\']([^"\']+)["\'][^>]*>/i', $content, $tm)) {
                $link['target'] = $tm[1];
            }
            if (empty($link['rel']) && preg_match('/<a\s[^>]*rel=["\']([^"\']+)["\'][^>]*>/i', $content, $rm)) {
                $link['rel'] = $rm[1];
            }
        }

        if (empty($link['href'])) {
            return null;
        }

        return $link;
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
