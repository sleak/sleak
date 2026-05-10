<?php

namespace App\View\Components\Organizers;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;
use App\Integrations\FocalPointPicker\FocalPoint;

class Section extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The segment element.
         *
         * @var string
         */
        public $element = null,

        /**
         * The segment theme color
         *
         * @var string
         */
        public $themeColor = null,

        /**
         * The segment size
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The segment full height
         *
         * @var bool
         */
        public $fullHeight = false,

        /**
         * The segment full height respect header
         *
         * @var bool
         */
        public $fullHeightRespectHeader = false,

        /**
         * The segment min height
         *
         * @var string
         */
        public $minHeight = null,

        /**
         * The segment min height small
         *
         * @var string
         */
        public $minHeightSm = null,

        /**
         * The segment min height medium
         *
         * @var string
         */
        public $minHeightMd = null,

        /**
         * The segment min height large
         *
         * @var string
         */
        public $minHeightLg = null,

        /**
         * The segment min height extra large
         *
         * @var string
         */
        public $minHeightXl = null,

        /**
         * The segment justify
         *
         * @var string
         */
        public $justify = null,

        /**
         * The segment align
         *
         * @var string
         */
        public $verticalAlign = null,

        /**
         * The segment background image
         *
         * @var string|int
         */
        public $backgroundImage = null,

        /**
         * The segment background position
         *
         * @var string|null
         */
        public $backgroundPosition = null,

        /**
         * Override focal point for background image. Use for static images (URL) or to override
         * attachment focal point. Accepts array ['x' => 0.5, 'y' => 0.1] or CSS string "50% 10%".
         *
         * @var array|string|null
         */
        public $backgroundFocalPoint = null,

        /**
         * The segment background size
         *
         * @var string
         */
        public $backgroundSize = 'cover',

        /**
         * The segment background repeat
         *
         * @var string
         */
        public $backgroundRepeat = 'no-repeat',

        /**
         * The segment overlay
         *
         * @var string
         */
        public $overlay = null,

        /**
         * The segment vertical spacing
         *
         * @var int
         */
        public $verticalSpacing = 4,

        /**
         * The segment no vertical spacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The segment class
         *
         * @var string
         */
        public $class = null,

        /**
         * The segment id
         *
         * @var string
         */
        public $id = null,

        /**
         * The segment content width
         *
         * @var string
         */
        public $align = 'full',

        /**
         * The segment style
         *
         * @var string
         */
        public $style = null,
    ) {
        if ($backgroundFocalPoint !== null && $backgroundFocalPoint !== '') {
            if (is_array($backgroundFocalPoint)) {
                $this->backgroundPosition = FocalPoint::toCssPosition($backgroundFocalPoint);
            } else {
                $this->backgroundPosition = (string) $backgroundFocalPoint;
            }
        } elseif (is_numeric($backgroundImage) && ($backgroundPosition === null || $backgroundPosition === '')) {
            $this->backgroundPosition = FocalPoint::getCssPosition((int) $backgroundImage) ?? 'center';
        }
        
        parent::__construct(...func_get_args());
    }

    /**
     * Compose component config (DSL configuration).
     * 
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {
        return Component::make('section')
            ->meta(
                element: 'section',
                slot: 'content',
            )
            
            ->baseClasses('relative overflow-x-clip')
            
            ->attribute('themeColor')
                ->variant('primary', 'bg-primary-100')
                ->variant('primary-dark', 'bg-primary-700 dark:bg-primary-200')
                ->variant('secondary', 'bg-secondary-100')
                ->variant('secondary-dark', 'bg-secondary-700 dark:bg-secondary-200')
                ->variant('success', 'bg-success-100')
                ->variant('success-dark', 'bg-success-700 dark:bg-success-200')
                ->variant('warning', 'bg-warning-100')
                ->variant('warning-dark', 'bg-warning-700 dark:bg-warning-200')
                ->variant('danger', 'bg-danger-100')
                ->variant('danger-dark', 'bg-danger-700 dark:bg-danger-200')
                ->variant('dark-gray', 'bg-gray-100 alternate')
                ->variant('gray', 'bg-gray-100 dark:bg-gray-200')
                ->end()
            
            ->attribute('size')
                ->variant('none', '')
                ->variant('xs', 'py-4')
                ->variant('sm', 'py-6')
                ->variant('md', 'py-10')
                ->variant('lg', 'py-14')
                ->variant('xl', 'py-16')
                ->variant('2xl', 'py-20')
                ->end()

            // Full height matrix: fullHeight x fullHeightRespectHeader
            ->matrix('fullHeight', 'fullHeightRespectHeader')
                ->when(true)
                    ->and(true, 'min-h-[calc(100vh-70px)]')
                    ->and(false, 'min-h-screen')
                ->end()
            
            ->attribute('overlay')
                ->variant('default', 'before:bg-black/35 dark:before:bg-white/35')
                ->variant('bottom', 'before:bg-gradient-to-t before:from-black/35 before:to-transparent dark:before:from-white/35')
                ->variant('top', 'before:bg-gradient-to-b before:from-black/35 before:to-transparent dark:before:from-white/35')
                ->end()

            ->when('overlay', 'relative before:absolute before:inset-0 before:z-10 overflow-hidden')
            
            ->attribute('align')
                ->variant('wide', 'max-w-7xl mx-auto')
                ->variant('boxed', 'max-w-6xl mx-auto')
                ->variant('full', '')
                ->end()
            
            // Include justify and align from common config
            ->includeCommon('justify', 'justify')
            ->includeCommon('verticalAlign')

            ->when('justify', 'flex')
            ->when('verticalAlign', 'flex')
            
            // Min height (responsive attribute from common config)
            ->includeCommon('minHeight')
                ->conditional('fullHeight', '!=', true)
                ->end()
            
            // Vertical spacing (from common config)
            ->includeCommon('verticalSpacing')
                ->conditional('noVerticalSpacing', '!=', true)
                ->end()
            
            // Dynamic attributes
            ->mapAttribute('id', 'id', 'string')
            
            // Style rules for background image
            ->style('background-image', 'backgroundImage', 'imageUrl', null, 'backgroundImage')
            ->style('background-position', 'backgroundPosition', 'focalPoint', 'center', 'backgroundImage')
            ->style('background-size', 'backgroundSize', 'string', 'cover', 'backgroundImage')
            ->style('background-repeat', 'backgroundRepeat', 'string', 'no-repeat', 'backgroundImage')

            ->when('backgroundImage', 'bg-cover bg-center bg-no-repeat')
            
            ->structure(
                Element::fragment('content')->slot()
            )
            ->toConfigArray() + [
                // Container properties (used by container div, not the section itself)
                'containerBase' => 'w-full mx-auto',
                'containerOverlay' => 'relative z-10',
                'containerPadding' => 'px-4 md:px-6 lg:px-8',
            ];
    }
}
