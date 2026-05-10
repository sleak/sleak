<?php

namespace App\View\Components\Content;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class ImageCard extends BaseComponent
{
    /**
     * When true, apply fixed min height for "no aspect ratio" layouts (matches legacy behavior).
     *
     * @var bool
     */
    public $fillHeight = false;

    /**
     * Create the component instance.
     */
    public function __construct(
        public $element = 'div',
        public $aspectRatio = 'landscape',
        public $stretch = false,
        public $clickable = false,
        public $overlay = true,
        public bool $boxed = true,
        public ?string $tone = null,
        public $hasLink = false,
        public $class = null,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * {@inheritdoc}
     */
    protected function initialize(...$args): void
    {
        $this->normalizeToneAttribute();

        $ratio = is_string($this->aspectRatio) ? trim($this->aspectRatio) : '';
        $this->fillHeight = !$this->stretch && $ratio === '';
    }

    /**
     * Accept stored semantic keys (primary) and legacy full class names (tone-primary).
     */
    protected function normalizeToneAttribute(): void
    {
        if ($this->tone === null) {
            return;
        }

        $raw = trim($this->tone);
        if ($raw === '') {
            $this->tone = null;

            return;
        }

        if (str_starts_with($raw, 'tone-')) {
            $raw = substr($raw, strlen('tone-'));
        }

        $this->tone = $raw !== '' ? $raw : null;
    }

    /**
     * DSL config — structure is fully declared here (Gutenberg reads the same config).
     */
    public static function compose(): ?array
    {
        return Component::make('image-card')
            ->meta(
                element: 'div',
                slot: 'inner',
            )
            ->baseClasses('overflow-hidden relative contrast-more:ring-1 contrast-more:ring-black @container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500')
            ->attribute('tone')
                ->variant('primary', 'tone-primary')
                ->variant('secondary', 'tone-secondary')
                ->end()
            ->attribute('stretch')
                ->variant('true', 'h-full flex flex-col')
                ->end()
            ->attribute('clickable')
                ->variant('true', 'group')
                ->end()
            ->attribute('hasLink')
                ->variant('true', 'group')
                ->end()
            ->when('boxed', 'rounded-lg')
            ->structure(
                Element::div('aspectOuter')
                    ->classes('w-full relative')
                    ->attribute('stretch')
                        ->variant('true', 'h-full')
                        ->end()
                    ->attribute('fillHeight')
                        ->variant('true', 'h-90')
                        ->end()
                    ->attribute('aspectRatio')
                        ->variant('square', 'aspect-square')
                        ->variant('landscape', 'aspect-3/2')
                        ->variant('portrait', 'aspect-3/4')
                        ->variant('wide', 'aspect-16/9')
                        ->variant('auto', 'aspect-auto')
                        ->end()
                    ->children(
                        Element::div('imageWrap')
                            ->classes('absolute inset-0 z-0 overflow-hidden')
                            ->attribute('clickable')
                                ->variant('true', 'transition-transform duration-300 ease-in-out group-hover:scale-105')
                                ->end()
                            ->children(
                                Element::div('imageInner')
                                    ->classes('h-full w-full')
                                    ->propSlot('image'),
                                Element::div('overlay')
                                    ->classes('absolute inset-0 z-5 bg-gradient-to-t from-black/90 via-black/30 dark:via-white/30 dark:from-white/90 to-transparent pointer-events-none')
                                    ->conditional('overlay')
                            ),
                        Element::div('body')
                            ->classes('absolute bottom-0 left-0 right-0 z-10 px-6 py-5 space-y-3')
                            ->attribute('hasLink')
                                ->variant('true', 'pointer-events-none')
                                ->end()
                            ->children(
                                Element::div('contentRow')
                                    ->classes('flex w-full min-w-0 flex-row items-start gap-3')
                                    ->children(
                                        Element::div('inner')
                                            ->classes('dark min-w-0 flex-1 space-y-1 space-nested-y-1')
                                            ->attribute('hasLink')
                                                ->variant(
                                                    'true',
                                                    'linked-card-headings linked-card-headings--arrow-end group-hover:[&_.wp-block-heading]:underline group-focus-within:[&_.wp-block-heading]:underline [&_.wp-block-heading]:underline-offset-3'
                                                )
                                                ->end()
                                            ->slot(),
                                        Element::div('bodyTrail')
                                            ->classes('pointer-events-none shrink-0 self-start pt-1')
                                            ->propSlot('bodyTrail')
                                    )
                            ),
                        Element::div('after')
                            ->classes('absolute inset-0 z-20 pointer-events-none')
                            ->propSlot('after')
                    )
            )
            ->toConfigArray();
    }
}
