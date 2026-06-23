<?php

namespace App\View\Components\Organizers;

use Sprout\View\Component as SproutComponent;
use App\Integrations\FocalPointPicker\FocalPoint;
use Sprout\Builders\ConditionBuilder;
use Sprout\Component;
use Sprout\Node;

class Section extends SproutComponent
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
         * Override focal point for background image.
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
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return array_merge(
            Component::make('section', tag: 'section')
                ->slot('content')
                ->classes('relative overflow-x-clip')
                ->match('themeColor')
                    ->case('primary')->classes('bg-primary-100')->end()
                    ->case('primary-dark')->classes('bg-primary-700 dark:bg-primary-200')->end()
                    ->case('secondary')->classes('bg-secondary-100')->end()
                    ->case('secondary-dark')->classes('bg-secondary-700 dark:bg-secondary-200')->end()
                    ->case('success')->classes('bg-success-100')->end()
                    ->case('success-dark')->classes('bg-success-700 dark:bg-success-200')->end()
                    ->case('warning')->classes('bg-warning-100')->end()
                    ->case('warning-dark')->classes('bg-warning-700 dark:bg-warning-200')->end()
                    ->case('danger')->classes('bg-danger-100')->end()
                    ->case('danger-dark')->classes('bg-danger-700 dark:bg-danger-200')->end()
                    ->case('dark-gray')->classes('bg-gray-100 dark')->end()
                    ->case('gray')->classes('bg-gray-100 dark:bg-gray-200')->end()
                    ->end()
                ->match('size')
                    ->case('none')->classes('')->end()
                    ->case('xs')->classes('py-4')->end()
                    ->case('sm')->classes('py-6')->end()
                    ->case('md')->classes('py-10')->end()
                    ->case('lg')->classes('py-14')->end()
                    ->case('xl')->classes('py-16')->end()
                    ->case('2xl')->classes('py-20')->end()
                    ->end()
                ->match('fullHeight', 'fullHeightRespectHeader')
                    ->case(true, true)->classes('min-h-[calc(100vh-70px)]')->end()
                    ->case(true, false)->classes('min-h-screen')->end()
                    ->end()
                ->match('overlay')
                    ->case('default')->classes('before:bg-black/35 dark:before:bg-white/35')->end()
                    ->case('bottom')->classes('before:bg-gradient-to-t before:from-black/35 before:to-transparent dark:before:from-white/35')->end()
                    ->case('top')->classes('before:bg-gradient-to-b before:from-black/35 before:to-transparent dark:before:from-white/35')->end()
                    ->end()
                ->classes('relative before:absolute before:inset-0 before:z-10 overflow-hidden')->when('overlay')
                ->match('align')
                    ->case('wide')->classes('max-w-7xl mx-auto')->end()
                    ->case('boxed')->classes('max-w-6xl mx-auto')->end()
                    ->case('full')->classes('')->end()
                    ->end()
                ->includeCommon('justify', 'justify')
                ->includeCommon('verticalAlign')
                ->classes('flex')->when('justify')
                ->classes('flex')->when('verticalAlign')
                ->includeCommon('minHeight', condition: ConditionBuilder::notEquals('fullHeight', true)->toArray())
                ->includeCommon('verticalSpacing', condition: ConditionBuilder::notEquals('noVerticalSpacing', true)->toArray())
                ->attr('id')->from('id')->cast('string')->end()
                ->style('background-image')->from('backgroundImage')->cast('imageUrl')->asCssUrl()->when('backgroundImage')->end()
                ->style('background-position')->from('backgroundPosition')->cast('focalPoint')->default('center')->when('backgroundImage')->end()
                ->style('background-size')->from('backgroundSize')->cast('string')->default('cover')->when('backgroundImage')->end()
                ->style('background-repeat')->from('backgroundRepeat')->cast('string')->default('no-repeat')->when('backgroundImage')->end()
                ->classes('bg-cover bg-center bg-no-repeat')->when('backgroundImage')
                ->children([
                    Node::make('content')->fragment()->holdsDefaultSlot(),
                ])
                ->toSchema(),
            [
                'containerBase' => 'w-full mx-auto',
                'containerOverlay' => 'relative z-10',
                'containerPadding' => 'px-4 md:px-6 lg:px-8',
            ]
        );
    }
}
