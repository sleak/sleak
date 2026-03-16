<?php

namespace App\Blocks\Filters;

use App\PostTypes\Attachment;
use Illuminate\Support\Facades\Blade;

/**
 * Filter for core/image block: renders through the theme's Image component
 * (focal point, aspect ratio, link, caption, etc.).
 */
class CoreImage
{
    public function __construct()
    {
        if (function_exists('add_filter')) {
            add_filter('render_block', [$this, 'render'], 10, 2);
        }
    }

    /**
     * Render core/image block through the theme's Image component.
     *
     * @param string $content The block content.
     * @param array $block The full block, including name and attributes.
     * @return string
     */
    public function render(string $content, array $block): string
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
}
