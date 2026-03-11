<?php

namespace App\Integrations\AdvancedCustomFields\Blocks;

use App\Integrations\AdvancedCustomFields\Acf;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class ImageGallery extends Block
{
    /**
     * The block slug.
     *
     * @var string
     */
    public $slug = 'image-gallery';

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
    public $icon = 'format-gallery';

    /**
     * The block keywords.
     *
     * @var array
     */
    public $keywords = [];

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
    public $template = [];

    /**
     * The block name.
     */
    public function getName(): string
    {
        return __('Image Gallery', 'sleak');
    }

    /**
     * The block description.
     */
    public function getDescription(): string
    {
        return __('Image slider with lightbox, configurable aspect ratio, theme color, and navigation options', 'sleak');
    }

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        $imageIds = Acf::getField('images') ?: [];
        $imageIds = array_filter(array_map('intval', (array) $imageIds));
        $images = array_map(function ($imageId) {
            return [
                'src' => wp_get_attachment_image_url($imageId, 'large') ?: '',
                'full_src' => wp_get_attachment_image_url($imageId, 'full') ?: '',
                'alt' => get_post_meta($imageId, '_wp_attachment_image_alt', true) ?: '',
            ];
        }, $imageIds);

        $aspectRatio = Acf::getField('aspect_ratio') ?: 'landscape';
        $effect = Acf::getField('effect') ?: 'fade';
        $showArrows = Acf::getField('show_arrows');
        $showProgress = Acf::getField('show_progress');
        $lightbox = Acf::getField('lightbox');
        $themeColor = Acf::getField('theme_color') ?: false;

        // True/False fields: use getField which returns 1/0, treat 1 as true
        if ($showArrows === null || $showArrows === '') {
            $showArrows = true;
        } else {
            $showArrows = (bool) $showArrows;
        }
        if ($showProgress === null || $showProgress === '') {
            $showProgress = true;
        } else {
            $showProgress = (bool) $showProgress;
        }
        if ($lightbox === null || $lightbox === '') {
            $lightbox = true;
        } else {
            $lightbox = (bool) $lightbox;
        }

        if (empty($themeColor)) {
            $themeColor = false;
        }

        return [
            'images' => $images,
            'aspectRatio' => $aspectRatio,
            'effect' => $effect,
            'showArrows' => $showArrows,
            'showProgress' => $showProgress,
            'lightbox' => $lightbox,
            'themeColor' => $themeColor,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('image-gallery');

        $fields
            ->addGallery('images', [
                'return_format' => 'id',
            ])
                ->setLabel(__('Images', 'sleak'))
                ->setInstructions(__('Select images for the gallery. Drag to reorder.', 'sleak'))

            ->addField('theme_color', 'theme-color-picker')
                ->setLabel(__('Theme Color', 'sleak'))
                ->setInstructions(__('Choose the theme color for navigation and progress bar', 'sleak'))
                ->setConfig('return_format', 'slug')
                ->setConfig('allowed_variants', ['500'])
                ->setConfig('allow_null', true)
                ->setConfig('default_value', 'primary')
                ->setConfig('color_mapping', [
                    'primary' => 'primary-500',
                    'secondary' => 'secondary-500',
                    'green' => 'green-500',
                    'red' => 'red-500',
                    'orange' => 'orange-500',
                    'blue' => 'blue-500',
                    'default' => 'gray-500',
                ])

            ->addSelect('aspect_ratio')
                ->setLabel(__('Aspect Ratio', 'sleak'))
                ->setInstructions(__('Choose the aspect ratio for the images', 'sleak'))
                ->setChoices([
                    'square' => __('Square', 'sleak'),
                    'landscape' => __('Landscape (3:2)', 'sleak'),
                    'portrait' => __('Portrait (3:4)', 'sleak'),
                    'wide' => __('Wide (16:9)', 'sleak'),
                    'auto' => __('Auto (natural)', 'sleak'),
                ])
                ->setDefaultValue('landscape')

            ->addSelect('effect')
                ->setLabel(__('Transition Effect', 'sleak'))
                ->setInstructions(__('Choose the slide transition effect', 'sleak'))
                ->setChoices([
                    'slide' => __('Slide', 'sleak'),
                    'fade' => __('Fade', 'sleak'),
                ])
                ->setDefaultValue('fade')

            ->addTrueFalse('show_arrows')
                ->setLabel(__('Show Arrows', 'sleak'))
                ->setInstructions(__('Show navigation arrows', 'sleak'))
                ->setDefaultValue(true)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addTrueFalse('show_progress')
                ->setLabel(__('Show Progress Bar', 'sleak'))
                ->setInstructions(__('Show the progress bar indicator', 'sleak'))
                ->setDefaultValue(true)
                ->setWrapper([
                    'width' => '33%',
                ])

            ->addTrueFalse('lightbox')
                ->setLabel(__('Lightbox', 'sleak'))
                ->setInstructions(__('Enable lightbox for click-to-enlarge', 'sleak'))
                ->setDefaultValue(true)
                ->setWrapper([
                    'width' => '33%',
                ]);

        return $fields->build();
    }
}
