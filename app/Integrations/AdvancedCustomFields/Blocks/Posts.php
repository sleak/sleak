<?php

namespace App\Integrations\AdvancedCustomFields\Blocks;

use App\Integrations\AdvancedCustomFields\Acf;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Posts extends Block
{
    /**
     * The block slug.
     *
     * @var string
     */
    public $slug = 'posts';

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
    public $icon = 'admin-post';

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
    public $template = [
        'core/heading' => ['placeholder' => 'Posts heading', 'level' => 2, 'fontSize' => 'heading-xl'],
        'core/paragraph' => ['placeholder' => 'Posts paragraph'],
    ];

    /**
     * The block name.
     */
    public function getName(): string
    {
        return __('Posts', 'sleak');
    }

    /**
     * The block description.
     */
    public function getDescription(): string
    {
        return __('A block that displays posts in a grid or carousel', 'sleak');
    }

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        $type = Acf::getField('type') ?: 'latest';
        $numberOfPosts = Acf::getField('number_of_posts') ?: 6;
        $customPosts = Acf::getField('custom_posts') ?: [];
        $appearance = Acf::getField('appearance') ?: 'grid';
        $variant = Acf::getField('variant') ?: 'default';
        $featuredFirst = (bool) Acf::getField('featured_first');

        $queryArgs = [
            'post_type' => 'post',
            'post_status' => 'publish',
        ];

        if ($type === 'latest') {
            $queryArgs['posts_per_page'] = (int) $numberOfPosts;
            $queryArgs['orderby'] = 'date';
            $queryArgs['order'] = 'DESC';
        } elseif ($type === 'custom' && !empty($customPosts)) {
            $queryArgs['post__in'] = $customPosts;
            $queryArgs['posts_per_page'] = -1;
            $queryArgs['orderby'] = 'post__in';
        }

        return [
            'query_args' => $queryArgs,
            'appearance' => $appearance,
            'variant' => $variant,
            'featured_first' => $featuredFirst,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('posts');

        $fields
            ->addSelect('type')
                ->setLabel(__('Type', 'sleak'))
                ->setInstructions(__('Choose how to select posts', 'sleak'))
                ->setChoices([
                    'latest' => __('Latest posts', 'sleak'),
                    'custom' => __('Custom', 'sleak'),
                ])
                ->setDefaultValue('latest')
                ->setRequired()
                ->setWrapper([
                    'width' => '50%',
                ])

            ->addSelect('appearance')
                ->setLabel(__('Appearance', 'sleak'))
                ->setInstructions(__('Choose how to display the posts', 'sleak'))
                ->setChoices([
                    'grid' => __('Grid', 'sleak'),
                    'carousel' => __('Carousel', 'sleak'),
                ])
                ->setDefaultValue('grid')
                ->setRequired()
                ->setWrapper([
                    'width' => '50%',
                ])

            ->addSelect('variant')
                ->setLabel(__('Variant', 'sleak'))
                ->setInstructions(__('Choose the entry template', 'sleak'))
                ->setChoices(collect(config('entries.variants', []))->map(fn ($label) => __($label, 'sleak'))->all())
                ->setDefaultValue('default')
                ->setWrapper([
                    'width' => '50%',
                ])

            ->addTrueFalse('featured_first')
                ->setLabel(__('Feature the first post', 'sleak'))
                ->setInstructions(__('Render the first post with the featured variant', 'sleak'))
                ->setWrapper([
                    'width' => '50%',
                ])

            ->addNumber('number_of_posts')
                ->setLabel(__('Number of posts', 'sleak'))
                ->setInstructions(__('How many posts to display', 'sleak'))
                ->setDefaultValue(6)
                ->conditional('type', '==', 'latest')
            ->addRelationship('custom_posts', [
                'post_type' => ['post'],
                'multiple' => true,
                'return_format' => 'id',
            ])
                ->setLabel(__('Custom posts', 'sleak'))
                ->setInstructions(__('Select specific posts to display', 'sleak'))
                ->conditional('type', '==', 'custom');

        return $fields->build();
    }
}