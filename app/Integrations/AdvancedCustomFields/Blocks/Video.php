<?php

namespace App\Integrations\AdvancedCustomFields\Blocks;

use App\Integrations\AdvancedCustomFields\Acf;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Video extends Block
{
    /**
     * The block slug.
     *
     * @var string
     */
    public $slug = 'video';

    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'sleak';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'video-alt';

    /**
     * The block keywords.
     *
     * @var array
     */
    public $keywords = ['video', 'youtube', 'background'];

    /**
     * The block post type allow list.
     *
     * @var array
     */
    public $post_types = [];

    /**
     * The parent block type allow list.
     *
     * @var array
     */
    public $parent = [];

    /**
     * The ancestor block type allow list.
     *
     * @var array
     */
    public $ancestor = [];

    /**
     * The default block mode.
     *
     * @var string
     */
    public $mode = 'preview';

    /**
     * The default block alignment.
     *
     * @var string
     */
    public $align = '';

    /**
     * The default block text alignment.
     *
     * @var string
     */
    public $align_text = '';

    /**
     * The default block content alignment.
     *
     * @var string
     */
    public $align_content = '';

    /**
     * The block API version.
     *
     * @var int
     */
    public $apiVersion = 3;

    /**
     * The block version.
     *
     * @var int
     */
    public $blockVersion = 3;

    /**
     * The supported block features.
     *
     * @var array
     */
    public $supports = [
        'align' => false,
        'align_text' => false,
        'align_content' => false,
        'full_height' => false,
        'anchor' => false,
        'mode' => true,
        'multiple' => true,
        'jsx' => true,
        'color' => [
            'background' => false,
            'text' => false,
            'gradients' => false,
        ],
        'spacing' => [
            'padding' => false,
            'margin' => false,
        ],
    ];

    /**
     * The block preview example data.
     *
     * @var array
     */
    public $example = [];

    /**
     * The block template.
     *
     * @var array
     */
    public $template = [
        'core/heading' => ['placeholder' => 'Heading', 'level' => 2, 'fontSize' => 'heading-xl'],
        'core/paragraph' => ['placeholder' => 'Paragraph'],
    ];

    /**
     * The block name.
     */
    public function getName(): string
    {
        return __('Video', 'sleak');
    }

    /**
     * The block description.
     */
    public function getDescription(): string
    {
        return __('Video block with YouTube or file upload, optional background mode and overlay content', 'sleak');
    }

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        $videoSource = Acf::getField('video_source') ?: 'youtube';
        $youtubeUrl = Acf::getField('youtube_url');
        $videoFile = Acf::getField('video_file');

        $src = null;
        if ($videoSource === 'youtube' && $youtubeUrl) {
            $src = is_string($youtubeUrl) ? trim($youtubeUrl) : null;
        } elseif ($videoSource === 'file' && $videoFile) {
            $src = is_array($videoFile) ? ($videoFile['ID'] ?? $videoFile['id'] ?? null) : $videoFile;
        }

        $nullIfEmpty = fn ($v) => ($v === '' || $v === null) ? null : $v;

        return [
            'src' => $src,
            'aspectRatio' => Acf::getField('aspect_ratio') ?: 'video',
            'minHeight' => $nullIfEmpty(Acf::getField('min_height')),
            'minHeightSm' => $nullIfEmpty(Acf::getField('min_height_sm')),
            'minHeightMd' => $nullIfEmpty(Acf::getField('min_height_md')),
            'minHeightLg' => $nullIfEmpty(Acf::getField('min_height_lg')),
            'minHeightXl' => $nullIfEmpty(Acf::getField('min_height_xl')),
            'autoplay' => (bool) Acf::getField('autoplay'),
            'mute' => Acf::getField('mute') !== false,
            'rounded' => Acf::getField('rounded') !== false,
            'background' => (bool) Acf::getField('background'),
            'overlay' => Acf::getField('overlay') && Acf::getField('background') ? Acf::getField('overlay') : '',
            'poster' => Acf::getField('poster') ?: null,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $minHeightChoices = [
            '300px' => '300px',
            '400px' => '400px',
            '500px' => '500px',
            '600px' => '600px',
            '700px' => '700px',
            '50dvh' => '50dvh',
            '75dvh' => '75dvh',
        ];

        $fields = Builder::make('video');

        $fields
            ->addSelect('video_source')
                ->setLabel(__('Video Source', 'sleak'))
                ->setInstructions(__('Choose the video source type', 'sleak'))
                ->setChoices([
                    'youtube' => __('YouTube', 'sleak'),
                    'file' => __('File Upload', 'sleak'),
                ])
                ->setDefaultValue('youtube')
                ->setRequired()

            ->addOembed('youtube_url')
                ->setLabel(__('YouTube URL', 'sleak'))
                ->setInstructions(__('Paste a YouTube video URL', 'sleak'))
                ->conditional('video_source', '==', 'youtube')

            ->addFile('video_file')
                ->setLabel(__('Video File', 'sleak'))
                ->setInstructions(__('Upload an MP4 or WebM video file', 'sleak'))
                ->setConfig('return_format', 'id')
                ->setConfig('mime_types', 'mp4,webm')
                ->conditional('video_source', '==', 'file')

            ->addImage('poster')
                ->setLabel(__('Poster Image', 'sleak'))
                ->setInstructions(__('Optional thumbnail shown before video plays (MP4 only)', 'sleak'))
                ->setConfig('return_format', 'id')
                ->setConfig('preview_size', 'medium')
                ->conditional('video_source', '==', 'file')

            ->addSelect('aspect_ratio')
                ->setLabel(__('Aspect Ratio', 'sleak'))
                ->setInstructions(__('Choose the aspect ratio of the video', 'sleak'))
                ->setChoices([
                    'video' => __('16:9 (video)', 'sleak'),
                    'square' => __('Square', 'sleak'),
                    '4/3' => __('4:3', 'sleak'),
                    '2/1' => __('2:1', 'sleak'),
                    'auto' => __('Auto', 'sleak'),
                ])
                ->setDefaultValue('video')
                ->setRequired()

            ->addTrueFalse('background')
                ->setLabel(__('Background Mode', 'sleak'))
                ->setInstructions(__('Use video as background with overlay content', 'sleak'))
                ->setDefaultValue(false)
                ->setWrapper([
                    'width' => '50%',
                ])

            ->addSelect('overlay')
                ->setLabel(__('Overlay Style', 'sleak'))
                ->setInstructions(__('Overlay style when background mode is enabled', 'sleak'))
                ->setChoices([
                    '' => __('None', 'sleak'),
                    'default' => __('Default', 'sleak'),
                    'top' => __('Top gradient', 'sleak'),
                    'bottom' => __('Bottom gradient', 'sleak'),
                ])
                ->setDefaultValue('default')
                ->conditional('background', '==', 1)
                ->setWrapper([
                    'width' => '50%',
                ])

            ->addTrueFalse('autoplay')
                ->setLabel(__('Autoplay', 'sleak'))
                ->setInstructions(__('Autoplay video on load', 'sleak'))
                ->setDefaultValue(false)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addTrueFalse('mute')
                ->setLabel(__('Mute', 'sleak'))
                ->setInstructions(__('Mute video (required for autoplay in most browsers)', 'sleak'))
                ->setDefaultValue(true)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addTrueFalse('rounded')
                ->setLabel(__('Rounded Corners', 'sleak'))
                ->setInstructions(__('Apply rounded corners to the video', 'sleak'))
                ->setDefaultValue(true)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addSelect('min_height')
                ->setLabel(__('Min Height', 'sleak'))
                ->setInstructions(__('Minimum height of the video area', 'sleak'))
                ->setChoices($minHeightChoices)
                ->setConfig('allow_null', true)
                ->conditional('background', '==', 1)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addSelect('min_height_sm')
                ->setLabel(__('Min Height (SM)', 'sleak'))
                ->setInstructions(__('Minimum height on small screens', 'sleak'))
                ->setChoices($minHeightChoices)
                ->setConfig('allow_null', true)
                ->conditional('background', '==', 1)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addSelect('min_height_md')
                ->setLabel(__('Min Height (MD)', 'sleak'))
                ->setInstructions(__('Minimum height on medium screens', 'sleak'))
                ->setChoices($minHeightChoices)
                ->setConfig('allow_null', true)
                ->conditional('background', '==', 1)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addSelect('min_height_lg')
                ->setLabel(__('Min Height (LG)', 'sleak'))
                ->setInstructions(__('Minimum height on large screens', 'sleak'))
                ->setChoices($minHeightChoices)
                ->setConfig('allow_null', true)
                ->conditional('background', '==', 1)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addSelect('min_height_xl')
                ->setLabel(__('Min Height (XL)', 'sleak'))
                ->setInstructions(__('Minimum height on extra large screens', 'sleak'))
                ->setChoices($minHeightChoices)
                ->setConfig('allow_null', true)
                ->conditional('background', '==', 1)
                ->setWrapper([
                    'width' => '33%',
                ]);

        return $fields->build();
    }
}
