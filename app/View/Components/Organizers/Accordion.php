<?php

namespace App\View\Components\Organizers;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Accordion extends SproutComponent
{
    public function __construct(
        public bool $single = false,
        public bool $faq = false,
        public ?string $instanceId = null,
        public string|false|null $class = false,
    ) {
        parent::__construct(...func_get_args());
    }

    /** @return array<string, mixed> */
    public static function schema(): array
    {
        return Component::make('accordion', tag: 'div')
            ->slot('content')
            ->classes('w-full divide-y divide-gray-200 contrast-more:divide-black')
            ->uniqueId('root')
            ->attr('data-accordion-id')->idRef('root')->end()
            ->attr('data-component', 'accordion')->end()
            ->match('single')
                ->case(true)
                    ->attr('x-data', 'accordion({ single: true })')
                    ->attr('data-single', 'true')
                    ->end()
                ->case(false)
                    ->attr('x-data', 'accordion({ single: false })')
                    ->attr('data-single', 'false')
                    ->end()
                ->end()
            ->xInit("init('{root}')")
            ->match('faq')
                ->case(true)
                    ->attr('itemscope', true)
                    ->attr('itemtype', 'https://schema.org/FAQPage')
                    ->end()
                ->end()
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot(),
            ])
            ->toSchema();
    }
}
