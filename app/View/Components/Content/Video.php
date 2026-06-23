<?php

namespace App\View\Components\Content;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Video extends SproutComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Video source: WordPress media ID, MP4 URL, YouTube ID, or YouTube URL.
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
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('video')
            ->slot('content')
            ->classes('relative overflow-hidden flex flex-col items-center justify-center bg-black dark')
            ->match('aspectRatio')
                ->case('video')->classes('aspect-video')->end()
                ->case('square')->classes('aspect-square')->end()
                ->case('4/3')->classes('aspect-[4/3]')->end()
                ->case('2/1')->classes('aspect-[2/1]')->end()
                ->case('auto')->classes('')->end()
                ->end()
            ->match('rounded')
                ->case(true)->classes('rounded-xl')->end()
                ->case(false)->classes('')->end()
                ->end()
            ->match('overlay')
                ->case('default')->classes('before:bg-black/35 dark:before:bg-white/35')->end()
                ->case('bottom')->classes('before:bg-gradient-to-t before:from-black/35 before:to-transparent dark:before:from-white/35')->end()
                ->case('top')->classes('before:bg-gradient-to-b before:from-black/35 before:to-transparent dark:before:from-white/35')->end()
                ->case('')->classes('')->end()
                ->end()
            ->classes('before:absolute before:inset-0 before:z-10')->when('overlay')
            ->includeCommon('minHeight')
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot(),
            ])
            ->toSchema();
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

        if (is_numeric($this->src)) {
            return 'video';
        }

        if (preg_match('#youtube\.com|youtu\.be#i', $value)) {
            return 'youtube';
        }

        if (strlen($value) === 11 && preg_match('/^[a-zA-Z0-9_-]+$/', $value) && ! ctype_digit($value)) {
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

        if (is_string($this->src) && ! empty(trim($this->src))) {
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

        if (strlen($value) === 11 && preg_match('/^[a-zA-Z0-9_-]+$/', $value)) {
            return $value;
        }

        $id = $this->extractYoutubeIdFromUrl($value);

        return ($id && strlen($id) === 11) ? $id : null;
    }

    /**
     * @param string $url
     * @return string|null
     */
    protected function extractYoutubeIdFromUrl(string $url): ?string
    {
        $url = trim($url);

        if (preg_match('#(?:youtu\.be/|youtube\.com/(?:embed|shorts)/)([a-zA-Z0-9_-]{11})#', $url, $m)) {
            return $m[1];
        }

        if (preg_match('#[?&]v=([a-zA-Z0-9_-]{11})#', $url, $m)) {
            return $m[1];
        }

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
        if (! $this->poster) {
            return null;
        }

        if (is_numeric($this->poster)) {
            return \App\getImageSrcFromId((int) $this->poster, 'full') ?: null;
        }

        if (is_string($this->poster) && ! empty($this->poster)) {
            return esc_url($this->poster);
        }

        return null;
    }

    protected ?string $youtubeContainerId = null;

    public function hasVideo(): bool
    {
        $type = $this->getVideoType();

        return ($type === 'video' && $this->resolveVideoUrl())
            || ($type === 'youtube' && $this->resolveYoutubeId());
    }

    public function getYoutubeContainerId(): string
    {
        if ($this->youtubeContainerId === null) {
            $this->youtubeContainerId = $this->hasVideo() && $this->getVideoType() === 'youtube'
                ? 'yt-'.uniqid()
                : '';
        }

        return $this->youtubeContainerId;
    }

    public function getVideoWrapperClasses(): string
    {
        $classes = new \App\Utilities\ClassFactory;

        $classes->apply($this->background
            ? 'absolute inset-0 z-0 overflow-hidden pointer-events-none'
            : 'relative z-0 w-full h-full overflow-hidden');

        return $classes->get();
    }

    public function getPlayerAttributes(): string
    {
        $attr = new \App\Utilities\AttributeFactory;
        $classes = new \App\Utilities\ClassFactory;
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
     * @return array<string, mixed>
     */
    public function getVideoConfig(): array
    {
        if (! $this->hasVideo()) {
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
