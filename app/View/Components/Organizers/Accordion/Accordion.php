<?php

namespace App\View\Components\Organizers\Accordion;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Accordion extends ParityComponent
{
    public function __construct(
        public bool $single = false,
        public bool $faq = false,
        public bool $boxed = true,
        public ?string $instanceId = null,
        public string|false|null $class = false,
    ) {}

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        return Component::make('accordion', tag: 'div')
            ->classes('w-full divide-y divide-border-subtle contrast-more:divide-contrast')
            ->attr('data-component', 'accordion')->end()
            ->interaction('disclosure-group', name: 'accordion')
                ->mode('single')
                ->end()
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
