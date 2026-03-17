<?php

namespace App\PostTypes;

use App\Abstracts\BasePostModel;
use App\Integrations\FocalPointPicker\FocalPoint;
use WP_Post;

class Attachment extends BasePostModel
{
    /**
     * Transform hydrated data to add attachment-specific fields.
     *
     * @param array $data
     * @param WP_Post $post
     * @return array
     */
    protected static function transform(array $data, WP_Post $post): array
    {
        $data['url'] = wp_get_attachment_url($post->ID) ?: '';
        $data['mime_type'] = $post->post_mime_type ?? '';

        $metadata = wp_get_attachment_metadata($post->ID);
        $data['metadata'] = is_array($metadata) ? $metadata : [];

        $data['alt'] = get_post_meta($post->ID, '_wp_attachment_image_alt', true) ?: '';

        if (!empty($data['metadata']['width'])) {
            $data['width'] = (int) $data['metadata']['width'];
        }
        if (!empty($data['metadata']['height'])) {
            $data['height'] = (int) $data['metadata']['height'];
        }

        if (!empty($data['metadata']['sizes']) && is_array($data['metadata']['sizes'])) {
            $data['sizes'] = static::buildSizesArray($post->ID, $data['metadata']['sizes'], $data['url']);
        } else {
            $data['sizes'] = [
                'full' => [
                    'url' => $data['url'],
                    'width' => (int) ($data['metadata']['width'] ?? 0),
                    'height' => (int) ($data['metadata']['height'] ?? 0),
                ],
            ];
        }

        return $data;
    }

    /**
     * Build sizes array with full URLs for each registered size.
     *
     * @param int $attachmentId
     * @param array $sizeMeta
     * @param string $fullUrl
     * @return array
     */
    protected static function buildSizesArray(int $attachmentId, array $sizeMeta, string $fullUrl): array
    {
        $sizes = [];
        $metadata = wp_get_attachment_metadata($attachmentId);
        $fullWidth = (int) ($metadata['width'] ?? 0);
        $fullHeight = (int) ($metadata['height'] ?? 0);

        foreach ($sizeMeta as $slug => $info) {
            $url = wp_get_attachment_image_url($attachmentId, $slug);
            $sizes[$slug] = [
                'url' => $url ?: '',
                'width' => (int) ($info['width'] ?? 0),
                'height' => (int) ($info['height'] ?? 0),
            ];
        }
        $sizes['full'] = [
            'url' => $fullUrl,
            'width' => $fullWidth,
            'height' => $fullHeight,
        ];

        return $sizes;
    }
    
    /**
     * Get the image element HTML for this attachment.
     *
     * @param string $size Image size (thumbnail, medium, large, full, etc.)
     * @param array<string, string> $attr Image attributes (class, alt, loading, style, etc.)
     * @return string HTML img element or empty string if not an image
     */
    public function imageElement(string $size = 'full', array $attr = []): string
    {
        if (!$this->isImage()) {
            return '';
        }

        $defaults = [
            'alt' => $this->alt(),
        ];
        $attr = array_merge($defaults, $attr);

        $html = wp_get_attachment_image($this->id, $size, false, $attr);

        return is_string($html) ? $html : '';
    }

    /**
     * Get the full URL of the attachment (media file).
     *
     * @return string
     */
    public function url(): string
    {
        return $this->attributes['url'] ?? wp_get_attachment_url($this->id) ?? '';
    }

    /**
     * Get the attachment page URL (permalink to the attachment post).
     *
     * @return string|null
     */
    public function attachmentPageUrl(): ?string
    {
        $url = get_attachment_link($this->id);
        
        return $url ?: null;
    }

    /**
     * Get the URL for a specific image size.
     *
     * @param string $size Image size (thumbnail, medium, large, full, etc.)
     * @return string
     */
    public function src(string $size = 'full'): string
    {
        if (strpos($this->mime_type ?? '', 'image/') === 0) {
            return wp_get_attachment_image_url($this->id, $size) ?? $this->url();
        }

        return wp_get_attachment_url($this->id) ?? '';
    }

    /**
     * Get available sizes with URLs.
     *
     * @return array
     */
    public function sizes(): array
    {
        return $this->attributes['sizes'] ?? [];
    }

    /**
     * Get the alt text.
     *
     * @return string
     */
    public function alt(): string
    {
        return $this->attributes['alt'] ?? get_post_meta($this->id, '_wp_attachment_image_alt', true) ?: '';
    }

     /**
     * Get the caption text.
     *
     * @return string
     */
    public function caption(): string
    {
        return $this->attributes['caption'] ?? get_post_field('post_excerpt', $this->id) ?: '';
    }


    /**
     * Get the MIME type.
     *
     * @return string
     */
    public function mimeType(): string
    {
        return $this->attributes['mime_type'] ?? $this->getOriginalPost()?->post_mime_type ?? '';
    }

    /**
     * Check if this is an image attachment.
     *
     * @return bool
     */
    public function isImage(): bool
    {
        return strpos($this->mimeType(), 'image/') === 0;
    }

    /**
     * Get focal point as array for this attachment.
     *
     * @return array<string, float>|null ['x' => 0.5, 'y' => 0.1] or null
     */
    public function focalPoint(): ?array
    {
        return FocalPoint::get($this->id);
    }

    /**
     * Get focal point as CSS position string for this attachment.
     *
     * @return string e.g. "50% 10%"
     */
    public function focalPointCss(): string
    {
        return FocalPoint::getCssPosition($this->id) ?? '50% 50%';
    }
}
