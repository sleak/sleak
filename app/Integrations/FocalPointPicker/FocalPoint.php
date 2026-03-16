<?php

namespace App\Integrations\FocalPointPicker;

class FocalPoint
{
    /**
     * Check if the focal point picker plugin is active.
     *
     * @return bool
     */
    public static function isActive(): bool
    {
        return function_exists('fcp_get_focalpoint');
    }

    /**
     * Get focal point as array for an attachment.
     *
     * @param int $attachmentId
     * @return array<string, float>|null ['x' => 0.5, 'y' => 0.1] or null
     */
    public static function get(int $attachmentId): ?array
    {
        if (!self::isActive()) {
            return null;
        }

        try {
            $focus = fcp_get_focalpoint($attachmentId);
            return [
                'x' => $focus->x ?? $focus->left ?? 0.5,
                'y' => $focus->y ?? $focus->top ?? 0.5,
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Get focal point as CSS position string for an attachment.
     *
     * @param int $attachmentId
     * @return string|null "50% 10%" or null
     */
    public static function getCssPosition(int $attachmentId): ?string
    {
        if (!self::isActive()) {
            return null;
        }

        try {
            $focus = fcp_get_focalpoint($attachmentId);
            $leftPercent = $focus->leftPercent ?? ($focus->xPercent ?? 50);
            $topPercent = $focus->topPercent ?? ($focus->yPercent ?? 50);
            return "{$leftPercent}% {$topPercent}%";
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Convert focal point array to CSS position string.
     *
     * @param array<string, float> $point ['x' => 0.5, 'y' => 0.1]
     * @return string "50% 10%"
     */
    public static function toCssPosition(array $point): string
    {
        $x = $point['x'] ?? $point['left'] ?? 0.5;
        $y = $point['y'] ?? $point['top'] ?? 0.5;

        $xPercent = round($x * 100);
        $yPercent = round($y * 100);

        return "{$xPercent}% {$yPercent}%";
    }

    /**
     * Parse CSS position string to focal point array.
     *
     * @param string $css "50% 10%" or "center"
     * @return array<string, float>|null ['x' => 0.5, 'y' => 0.1] or null
     */
    public static function fromCssPosition(string $css): ?array
    {
        $css = trim($css);
        if ($css === '') {
            return null;
        }

        if ($css === 'center') {
            return ['x' => 0.5, 'y' => 0.5];
        }

        if (preg_match('/^(\d+(?:\.\d+)?)\s*%\s+(\d+(?:\.\d+)?)\s*%$/', $css, $m)) {
            return [
                'x' => (float) $m[1] / 100,
                'y' => (float) $m[2] / 100,
            ];
        }

        return null;
    }
}
