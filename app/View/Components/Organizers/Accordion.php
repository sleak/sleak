<?php

namespace App\View\Components\Organizers;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Accordion extends ParityComponent
{
    public function __construct(
        public bool $single = false,
        public bool $faq = false,
        public ?string $instanceId = null,
        public string|false|null $class = false,
    ) {}

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('accordion', tag: 'div')
            ->classes('w-full divide-y divide-border-subtle contrast-more:divide-contrast')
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
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();
    }
}
