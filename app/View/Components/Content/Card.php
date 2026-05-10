<?php

namespace App\View\Components\Content;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Card extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        public $element = 'div',
        public $themeColor = null,
        public $imageAspectRatio = null,
        public $size = 'md',
        public $stretch = false,
        public $clickable = false,
        public $hasLink = false,
        /**
         * Optional semantic tone on the root. Null = no tone class.
         */
        public ?string $tone = null,

        /**
         * @var bool
         */
        public bool $boxed = true,

        public $class = null,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * DSL config — all structure classes are declared here so PHP and the block editor stay in sync.
     */
    public static function compose(): ?array
    {
        return Component::make('card')
            ->meta(
                element: 'div',
                slot: 'inner',
            )
            ->baseClasses('relative flex flex-col gap-4 contrast-more:ring-1 contrast-more:ring-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500')
            ->attribute('tone')
                ->variant('primary', 'tone-primary')
                ->variant('secondary', 'tone-secondary')
                ->end()
            ->attribute('stretch')
                ->variant('true', 'h-full')
                ->end()
            ->attribute('clickable')
                ->variant('true', 'transition-transform duration-200 ease-in-out hover:scale-102')
                ->end()
            ->attribute('hasLink')
                ->variant('true', 'group')
                ->end()
            ->when('boxed', 'rounded-xl overflow-hidden')
            ->matrix('boxed', 'size')
                ->when(true)->and('xs', 'p-1 md:p-2')
                ->when(true)->and('sm', 'p-2 md:p-3')
                ->when(true)->and('md', 'p-3 md:p-4')
                ->when(true)->and('lg', 'p-4 md:p-5')
                ->end()
            ->matrix('boxed', 'themeColor')
                ->when(true)->and('primary', 'bg-primary-50')
                ->when(true)->and('secondary', 'bg-secondary-50')
                ->when(true)->and('green', 'bg-green-50')
                ->when(true)->and('orange', 'bg-orange-50')
                ->when(true)->and('red', 'bg-red-50')
                ->when(true)->and('blue', 'bg-blue-50')
                ->when(true)->and('default', 'bg-gray-100')
                ->end()
            ->structure(
                Element::div('image')
                    ->classes('w-full rounded-lg shrink-0 overflow-hidden relative z-10')
                    ->attribute('imageAspectRatio')
                        ->variant('square', 'aspect-square')
                        ->variant('landscape', 'aspect-video')
                        ->variant('portrait', 'aspect-[4/3]')
                        ->variant('wide', 'aspect-[21/9]')
                        ->default('')
                        ->end()
                    ->propSlot('image'),
                Element::div('body')
                    ->classes('flex flex-col min-h-0 px-2')
                    ->attribute('stretch')
                        ->variant('true', 'flex-1')
                        ->end()
                    ->attribute('hasLink')
                        ->variant('true', 'pointer-events-none')
                        ->end()
                    ->children(
                        Element::div('inner')
                            ->classes('z-10 space-y-2 space-nested-y-2')
                            ->attribute('stretch')
                                ->variant('true', 'flex flex-col flex-1 min-h-0')
                                ->end()
                            ->attribute('hasLink')
                                ->variant(
                                    'true',
                                    'linked-card-headings group-hover:[&_.wp-block-heading]:underline group-focus-within:[&_.wp-block-heading]:underline [&_.wp-block-heading]:underline-offset-3'
                                )
                                ->end()
                            ->slot(),
                    ),
                Element::div('after')
                    ->classes('')
                    ->attribute('hasLink')
                        ->variant('true', 'absolute inset-0 z-20 pointer-events-none')
                        ->end()
                    ->propSlot('after'),
            )
            ->toConfigArray();
    }
}
