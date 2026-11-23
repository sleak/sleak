<?php

namespace App\Editor\Filters;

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
        $scale = $attrs['scale'] ?? null;
        $caption = $this->resolveCoreImageCaption($attrs, $content);
        $showCaption = $this->blockHtmlHasFigcaption($content);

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

        $fillContainer = !$this->coreImageHasCustomDimensions($attrs);

        $serializedImgAttrs = $this->parseCoreImageImgFromSavedContent($content);
        if (
            ($serializedImgAttrs['style'] ?? null) === null
            && ($serializedImgAttrs['width'] ?? null) === null
            && ($serializedImgAttrs['height'] ?? null) === null
            && $this->coreImageHasCustomDimensions($attrs)
        ) {
            $serializedImgAttrs = $this->buildCoreImageSerializedImgFromAttrs($attrs, $id);
        }

        if (!empty($serializedImgAttrs['class'])) {
            $serializedImgAttrs['class'] = $this->filterSerializedImgClass($serializedImgAttrs['class']);
        }

        $serializedImgAttrs = array_filter(
            $serializedImgAttrs,
            static fn ($v) => $v !== null && $v !== ''
        );
        $serializedImgAttrs = $serializedImgAttrs === [] ? null : $serializedImgAttrs;

        return Blade::render(
            '<x-content.image
                :id="$id"
                :url="$url"
                :alt="$alt"
                :focal-point="$focalPoint"
                :size="$sizeSlug"
                :object-fit="$scale"
                :aspect-ratio="$aspectRatio"
                :caption="$caption"
                :show-caption="$showCaption"
                :link="$link"
                :figure-class="$figureClass ?: null"
                :rounded="$rounded"
                :fill-container="$fillContainer"
                :serialized-img-attrs="$serializedImgAttrs"
            />
            ',
            [
                'id' => $id,
                'url' => $url,
                'alt' => $alt,
                'focalPoint' => $focalPoint,
                'scale' => $scale,
                'sizeSlug' => $sizeSlug,
                'aspectRatio' => $aspectRatio,
                'caption' => $caption,
                'showCaption' => $showCaption,
                'link' => $link,
                'figureClass' => $figureClass ?: null,
                'rounded' => $rounded,
                'fillContainer' => $fillContainer,
                'serializedImgAttrs' => $serializedImgAttrs,
            ]
        );
    }

    /**
     * True when the block has explicit width and/or height from the editor (resize / dimensions).
     */
    private function coreImageHasCustomDimensions(array $attrs): bool
    {
        $width = $attrs['width'] ?? null;
        $height = $attrs['height'] ?? null;

        return $this->coreImageDimensionIsSet($width) || $this->coreImageDimensionIsSet($height);
    }

    /**
     * @param mixed $value
     */
    private function coreImageDimensionIsSet($value): bool
    {
        if ($value === null || $value === '' || $value === false) {
            return false;
        }

        if (is_numeric($value)) {
            return (float) $value > 0;
        }

        if (is_string($value)) {
            $trimmed = trim($value);

            return $trimmed !== '' && $trimmed !== '0' && $trimmed !== '0px';
        }

        return true;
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

    /** @var array<string> Allowed inline/block tags in rich-text captions. */
    private const RICH_TEXT_TAGS = ['p', 'strong', 'em', 's', 'a', 'br', 'code', 'sub', 'sup'];

    /**
     * Convert block editor rich-text array to HTML.
     *
     * Caption with source "rich-text" is stored as nested nodes: type, props (children, href, etc.).
     * Output is sanitized by wp_kses_post before rendering.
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

            $type = strtolower($node['type'] ?? 'span');
            $props = $node['props'] ?? [];
            $children = $props['children'] ?? $node['children'] ?? [];
            $childHtml = is_array($children)
                ? $this->richTextArrayToHtml($children)
                : esc_html((string) $children);

            $tag = in_array($type, self::RICH_TEXT_TAGS, true) ? $type : 'span';

            if ($tag === 'br') {
                $html .= '<br>';
            } elseif ($tag === 'a') {
                $href = esc_url($props['href'] ?? '');
                $html .= '<a href="' . $href . '">' . $childHtml . '</a>';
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
        if ($content === '') {
            return null;
        }
        
        $dom = $this->loadHtmlFragment($content);
        $nodes = $dom->getElementsByTagName('figcaption');

        if ($nodes->length === 0) {
            return null;
        }

        return trim($this->getInnerHtml($nodes->item(0)));
    }

    /**
     * Check if the block HTML has a figcaption element.
     *
     * @param string $content Block HTML content
     * @return bool
     */
    protected function blockHtmlHasFigcaption(string $content): bool
    {
        if ($content === '') {
            return false;
        }

        $dom = $this->loadHtmlFragment($content);

        return $dom->getElementsByTagName('figcaption')->length > 0;
    }

    /**
     * Load HTML fragment into DOMDocument.
     */
    public static function loadHtmlFragment(string $html): \DOMDocument
    {
        $dom = new \DOMDocument();
        // loadHTML() treats input as ISO-8859-1 unless UTF-8 is declared; Gutenberg HTML is UTF-8.
        $markup = '<?xml encoding="UTF-8">' . '<div>' . $html . '</div>';
        @$dom->loadHTML($markup);

        return $dom;
    }

    /**
     * Get inner HTML of a DOM node.
     */
    protected function getInnerHtml(\DOMNode $node): string
    {
        $html = '';
        foreach ($node->childNodes as $child) {
            $html .= $node->ownerDocument->saveHTML($child);
        }

        return $html;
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
     * Build link array from core/image block content.
     *
     * core/image is a static block: link attributes (href, target, rel, title, etc.)
     * are serialized into the saved HTML, not in block attrs. Only `linkDestination`
     * is available in attrs. We parse the <a> tag from content as the source of truth.
     *
     * @param array $attrs Block attributes (only linkDestination is reliable)
     * @param int|null $attachmentId Attachment ID (for attachment/media link fallback)
     * @param string $content Rendered block content containing the <a> tag
     * @return array|null
     */
    protected function buildCoreImageLink(array $attrs, ?int $attachmentId, string $content = ''): ?array
    {
        $linkDestination = $attrs['linkDestination'] ?? 'none';
        if ($linkDestination === 'none') {
            return null;
        }

        $link = $content !== '' ? $this->parseAnchorFromContent($content) : null;

        if ($link) {
            return array_filter($link, fn ($v) => $v !== null && $v !== '');
        }

        if (($linkDestination === 'attachment' || $linkDestination === 'media') && $attachmentId) {
            $attachment = Attachment::find($attachmentId);
            if ($attachment) {
                return [
                    'href' => $linkDestination === 'attachment'
                        ? $attachment->attachmentPageUrl()
                        : $attachment->url(),
                ];
            }
        }

        return null;
    }

    /**
     * Parse all link attributes from first anchor in block content.
     *
     * @return array<string, string|null>
     */
    protected function parseAnchorFromContent(string $content): ?array
    {
        $dom = $this->loadHtmlFragment($content);
        $anchors = $dom->getElementsByTagName('a');
        if ($anchors->length === 0) {
            return null;
        }

        $a = $anchors->item(0);
        $href = $a->getAttribute('href');
        if ($href === '') {
            return null;
        }

        $result = ['href' => $href];

        foreach (['target', 'rel', 'title', 'download', 'class', 'id'] as $attr) {
            $val = $a->getAttribute($attr);
            $result[$attr] = $val !== '' ? $val : null;
        }
        
        return $result;
    }

    /**
     * Read width, height, style, and class from the first <img> in core/image saved HTML.
     * Matches what WordPress serializes (aspect-ratio, width: Npx, height:auto, wp-image-{id}, etc.).
     *
     * @return array{width?: string|null, height?: string|null, style?: string|null, class?: string|null}
     */
    protected function parseCoreImageImgFromSavedContent(string $content): array
    {
        $empty = ['width' => null, 'height' => null, 'style' => null, 'class' => null];

        if ($content === '' || ! class_exists('WP_HTML_Tag_Processor')) {
            return $empty;
        }

        $processor = new \WP_HTML_Tag_Processor($content);

        if (! $processor->next_tag('img')) {
            return $empty;
        }

        return [
            'width' => $this->normalizeImgAttributeString($processor->get_attribute('width')),
            'height' => $this->normalizeImgAttributeString($processor->get_attribute('height')),
            'style' => $this->normalizeImgAttributeString($processor->get_attribute('style')),
            'class' => $this->normalizeImgAttributeString($processor->get_attribute('class')),
        ];
    }

    /**
     * When saved HTML is missing dimensions/style on <img>, approximate Gutenberg’s inline styles from block attrs + attachment metadata.
     *
     * @param array<string, mixed> $attrs
     * @return array{width?: string|null, height?: string|null, style?: string|null, class?: string|null}
     */
    protected function buildCoreImageSerializedImgFromAttrs(array $attrs, ?int $attachmentId): array
    {
        $empty = ['width' => null, 'height' => null, 'style' => null, 'class' => null];

        $wAttr = $attrs['width'] ?? null;
        $hAttr = $attrs['height'] ?? null;

        if (($wAttr === null || $wAttr === '') && ($hAttr === null || $hAttr === '')) {
            return $empty;
        }

        $meta = ($attachmentId && function_exists('wp_get_attachment_metadata'))
            ? wp_get_attachment_metadata($attachmentId)
            : null;
        $mw = isset($meta['width']) ? (float) $meta['width'] : null;
        $mh = isset($meta['height']) ? (float) $meta['height'] : null;

        $styleParts = [];

        if ($wAttr !== null && $wAttr !== '') {
            $styleParts[] = 'width:' . $this->normalizeCssDimension((string) $wAttr);
        }

        if ($hAttr !== null && $hAttr !== '' && strtolower((string) $hAttr) !== 'auto') {
            $styleParts[] = 'height:' . $this->normalizeCssDimension((string) $hAttr);
        } else {
            $styleParts[] = 'height:auto';
        }

        $htmlW = ($mw && $mw > 0) ? (string) (int) $mw : $this->normalizeImgDimensionAttr($wAttr);
        $htmlH = ($mh && $mh > 0) ? (string) (int) $mh : $this->normalizeImgDimensionAttr($hAttr);

        return [
            'width' => $htmlW,
            'height' => $htmlH,
            'style' => $styleParts !== [] ? implode(';', $styleParts) : null,
            'class' => null,
        ];
    }

    /**
     * Remove WordPress core image classes that should not be forwarded to the theme Image component.
     */
    protected function filterSerializedImgClass(?string $class): ?string
    {
        if ($class === null || $class === '') {
            return null;
        }

        $filtered = array_values(array_filter(
            preg_split('/\s+/', trim($class)) ?: [],
            static fn (string $token) => !preg_match('/^wp-image-\d+$/', $token)
        ));

        return $filtered !== [] ? implode(' ', $filtered) : null;
    }

    /**
     * @param mixed $value
     */
    protected function normalizeImgAttributeString($value): ?string
    {
        if ($value === null || $value === false) {
            return null;
        }

        $s = trim((string) $value);

        return $s !== '' ? $s : null;
    }

    /**
     * width/height HTML attributes: digits only (Gutenberg / browser output).
     *
     * @param mixed $value
     */
    protected function normalizeImgDimensionAttr($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (string) (int) $value;
        }

        $s = trim((string) $value);
        if (preg_match('/^(\d+(?:\.\d+)?)px$/i', $s, $m)) {
            return (string) (int) round((float) $m[1]);
        }

        if (is_numeric($s)) {
            return (string) (int) $s;
        }

        return null;
    }

    protected function normalizeCssDimension(string $value): string
    {
        $t = trim($value);

        if ($t === '') {
            return $t;
        }

        if (preg_match('/^-?\d+(\.\d+)?(px|%|em|rem|vh|vw)?$/i', $t)) {
            return $t;
        }

        if (is_numeric($t)) {
            return $t . 'px';
        }

        return $t;
    }
}