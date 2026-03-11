<?php

namespace App\View\Components\Content;

use App\Abstracts\BaseComponent;
use App\Utilities\AttributeFactory;
use App\Utilities\ClassFactory;
use App\Dsl\Component;
use App\Dsl\Element;

use function App\getImageSrcFromId;

class Video extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Video source: WordPress media ID, MP4 URL, YouTube ID, or YouTube URL.
         * Type is auto-detected from the value.
         *
         * @var string|int|null
         */
        public $src = null,

        /**
         * Aspect ratio: 'video', 'square', '4/3', '16/9', '2/1', '3/1', 'auto'
         *
         * @var string
         */
        public $aspectRatio = 'video',

        /**
         * Min height (e.g. '400px', '600px')
         *
         * @var string|null
         */
        public $minHeight = null,

        /**
         * Min height small breakpoint
         *
         * @var string|null
         */
        public $minHeightSm = null,

        /**
         * Min height medium breakpoint
         *
         * @var string|null
         */
        public $minHeightMd = null,

        /**
         * Min height large breakpoint
         *
         * @var string|null
         */
        public $minHeightLg = null,

        /**
         * Min height extra large breakpoint
         *
         * @var string|null
         */
        public $minHeightXl = null,

        /**
         * Autoplay on load
         *
         * @var bool
         */
        public $autoplay = false,

        /**
         * Mute (required for autoplay)
         *
         * @var bool
         */
        public $mute = true,

        /**
         * Rounded corners
         *
         * @var bool
         */
        public $rounded = true,

        /**
         * Background mode: video as background with overlay and slot.
         * Primary mode: video as main content with native controls, no overlay, no slot.
         *
         * @var bool
         */
        public $background = false,

        /**
         * Overlay style: '', 'default', 'top', 'bottom' (only when background=true)
         *
         * @var string
         */
        public $overlay = '',

        /**
         * Poster image for MP4 (URL or media ID)
         *
         * @var string|int|null
         */
        public $poster = null,

        /**
         * Component class
         *
         * @var string|null
         */
        public $class = null,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * Compose component config (DSL configuration).
     *
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {
        return Component::make('video')
            ->meta(
                element: 'div',
                slot: 'content',
            )
            ->baseClasses('relative overflow-hidden flex flex-col items-center justify-center bg-black dark')
            ->attribute('aspectRatio')
                ->variant('video', 'aspect-video')
                ->variant('square', 'aspect-square')
                ->variant('4/3', 'aspect-[4/3]')
                ->variant('2/1', 'aspect-[2/1]')
                ->variant('auto', '')
                ->end()
            ->attribute('rounded')
                ->variant('true', 'rounded-xl')
                ->variant('false', '')
                ->end()
            ->attribute('overlay')
                ->variant('default', 'before:bg-black/35 dark:before:bg-white/35')
                ->variant('bottom', 'before:bg-gradient-to-t before:from-black/35 before:to-transparent dark:before:from-white/35')
                ->variant('top', 'before:bg-gradient-to-b before:from-black/35 before:to-transparent dark:before:from-white/35')
                ->variant('', '')
                ->end()
            ->when('overlay', 'before:absolute before:inset-0 before:z-10')
            ->includeCommon('minHeight')
                ->end()
            ->structure(
                Element::fragment('content')->slot()
            )
            ->toConfigArray();
    }

    /**
     * Detect video type from src.
     *
     * @return 'youtube'|'video'|null
     */
    public function getVideoType(): ?string
    {
        if ($this->src === null || $this->src === '') {
            return null;
        }

        $value = trim((string) $this->src);

        if ($value === '') {
            return null;
        }

        // Numeric = WordPress media ID = MP4
        if (is_numeric($this->src)) {
            return 'video';
        }

        // URL contains YouTube
        if (preg_match('#youtube\.com|youtu\.be#i', $value)) {
            return 'youtube';
        }

        // 11-char alphanumeric ID (YouTube IDs contain letters, media IDs are numeric)
        if (strlen($value) === 11 && preg_match('/^[a-zA-Z0-9_-]+$/', $value) && !ctype_digit($value)) {
            return 'youtube';
        }

        return 'video';
    }

    /**
     * Resolve the video URL for MP4 (from ID or URL).
     *
     * @return string|null
     */
    public function resolveVideoUrl(): ?string
    {
        if ($this->getVideoType() !== 'video') {
            return null;
        }

        if (is_numeric($this->src)) {
            $url = wp_get_attachment_url((int) $this->src);
            return $url ? esc_url($url) : null;
        }

        if (is_string($this->src) && !empty(trim($this->src))) {
            return esc_url(trim($this->src));
        }

        return null;
    }

    /**
     * Resolve YouTube video ID from src (ID or URL).
     *
     * @return string|null
     */
    public function resolveYoutubeId(): ?string
    {
        if ($this->getVideoType() !== 'youtube') {
            return null;
        }

        $value = trim((string) $this->src);

        if ($value === '') {
            return null;
        }

        // Already an 11-character video ID
        if (strlen($value) === 11 && preg_match('/^[a-zA-Z0-9_-]+$/', $value)) {
            return $value;
        }

        // Extract from URL
        $id = $this->extractYoutubeIdFromUrl($value);

        return ($id && strlen($id) === 11) ? $id : null;
    }

    /**
     * Extract YouTube video ID from a URL.
     *
     * @param string $url
     * @return string|null
     */
    protected function extractYoutubeIdFromUrl(string $url): ?string
    {
        $url = trim($url);

        // youtu.be/VIDEO_ID, youtube.com/embed/VIDEO_ID, youtube.com/shorts/VIDEO_ID
        if (preg_match('#(?:youtu\.be/|youtube\.com/(?:embed|shorts)/)([a-zA-Z0-9_-]{11})#', $url, $m)) {
            return $m[1];
        }

        // youtube.com/watch?v=VIDEO_ID
        if (preg_match('#[?&]v=([a-zA-Z0-9_-]{11})#', $url, $m)) {
            return $m[1];
        }

        // youtube.com/v/VIDEO_ID
        if (preg_match('#youtube\.com/v/([a-zA-Z0-9_-]{11})#', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * Resolve poster image URL.
     *
     * @return string|null
     */
    public function resolvePosterUrl(): ?string
    {
        if (!$this->poster) {
            return null;
        }

        if (is_numeric($this->poster)) {
            return getImageSrcFromId((int) $this->poster, 'full') ?: null;
        }

        if (is_string($this->poster) && !empty($this->poster)) {
            return esc_url($this->poster);
        }

        return null;
    }

    /**
     * Cached YouTube container ID.
     *
     * @var string|null
     */
    protected ?string $youtubeContainerId = null;

    /**
     * Whether the component has a valid video source.
     *
     * @return bool
     */
    public function hasVideo(): bool
    {
        $type = $this->getVideoType();
        return ($type === 'video' && $this->resolveVideoUrl())
            || ($type === 'youtube' && $this->resolveYoutubeId());
    }

    /**
     * Get unique YouTube container ID.
     *
     * @return string
     */
    public function getYoutubeContainerId(): string
    {
        if ($this->youtubeContainerId === null) {
            $this->youtubeContainerId = $this->hasVideo() && $this->getVideoType() === 'youtube'
                ? 'yt-' . uniqid()
                : '';
        }

        return $this->youtubeContainerId;
    }

    /**
     * Get wrapper classes for the video/player container.
     *
     * @return string
     */
    public function getVideoWrapperClasses(): string
    {
        $classes = new ClassFactory();

        $classes->apply($this->background
            ? 'absolute inset-0 z-0 overflow-hidden pointer-events-none'
            : 'relative z-0 w-full h-full overflow-hidden');

        return $classes->get();
    }

    /**
     * Get attributes for the player element (video or YouTube container).
     *
     * @return string
     */
    public function getPlayerAttributes(): string
    {
        $attr = new AttributeFactory();
        $classes = new ClassFactory();
        $type = $this->getVideoType();

        if ($type === 'youtube') {
            $classes->apply($this->background ? 'absolute inset-0 w-full h-full' : 'w-full h-full');
            $attr->add('id', $this->getYoutubeContainerId());
            $attr->add('class', $classes->get());

            return $attr->get();
        }

        $classes->apply($this->background
            ? 'absolute inset-0 w-full !h-full object-cover'
            : 'w-full !h-full object-contain');
        $attr->add('class', $classes->get());
        $attr->add('playsinline', true);
        $attr->add('preload', 'metadata');

        if ($this->background) {
            $attr->add('muted', true);
            $attr->add('loop', true);
            $attr->add('x-ref', 'videoEl');
            if ($poster = $this->resolvePosterUrl()) {
                $attr->add('poster', $poster);
            }
            if ($this->autoplay) {
                $attr->add('autoplay', true);
            }
        } else {
            $attr->add('controls', true);
            if ($poster = $this->resolvePosterUrl()) {
                $attr->add('poster', $poster);
            }
        }

        return $attr->get();
    }

    /**
     * Get video config for Alpine.js.
     *
     * @return array
     */
    public function getVideoConfig(): array
    {
        if (!$this->hasVideo()) {
            return [];
        }

        return [
            'type' => $this->getVideoType(),
            'videoUrl' => $this->resolveVideoUrl(),
            'youtubeId' => $this->resolveYoutubeId(),
            'containerId' => $this->getYoutubeContainerId(),
            'autoplay' => $this->autoplay,
            'mute' => $this->mute,
            'background' => $this->background,
        ];
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|\Closure|string
     */
    public function render()
    {        
        return $this->view('components.content.video', [
            'hasVideo' => $this->hasVideo(),
            'isBackground' => $this->background,
            'videoType' => $this->getVideoType(),
            'videoWrapperClasses' => $this->getVideoWrapperClasses(),
            'playerAttributes' => $this->getPlayerAttributes(),
            'resolvedVideoUrl' => $this->resolveVideoUrl(),
            'videoConfig' => $this->getVideoConfig(),
        ]);
    }
}
