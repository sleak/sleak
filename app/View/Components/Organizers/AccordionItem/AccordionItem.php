<?php

namespace App\View\Components\Organizers\AccordionItem;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class AccordionItem extends ParityComponent
{
    public function __construct(
        public ?string $title = null,
        public ?string $id = null,
        public ?string $instanceId = null,
        public bool $open = false,
        public bool $faq = false,
        public bool $boxed = true,
        public string|false|null $class = false,
    ) {}

    protected function prepare(): void
    {
        if ($this->instanceId === null || $this->instanceId === '') {
            $this->instanceId = $this->id ?: null;
        }

        foreach (['boxed', 'faq'] as $prop) {
            $inherited = app('view')->getConsumableComponentData($prop);

            if (is_bool($inherited)) {
                $this->{$prop} = $inherited;
            }
        }
    }

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        $triggerBase = 'flex w-full items-center justify-between gap-default text-left font-semibold transition-colors duration-200 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-inset focus-visible:ring-offset-0';
        $iconClasses = 'size-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none text-current';

        return Component::make('accordion-item', tag: 'div')
            ->classes('group relative')
            ->attrs([
                'data-accordion-item' => '',
                'data-component' => 'accordion-item',
            ])
            ->interaction('disclosure', name: 'item')
                ->state('open')
                ->group('accordion')
                ->end()
            ->match('boxed')
                ->case(true)->classes('overflow-hidden border border-border-subtle bg-page text-primary first:rounded-t-large last:rounded-b-large first:border-t last:border-b -mt-px first:mt-0 contrast-more:border-contrast')->end()
                ->case(false)->classes('bg-transparent text-primary')->end()
                ->end()
            ->match('faq')
                ->case(true)
                    ->attr('itemprop', 'mainEntity')
                    ->attr('itemscope', true)
                    ->attr('itemtype', 'https://schema.org/Question')
                    ->end()
                ->end()
            ->children([
                Node::make('trigger', tag: 'button')
                    ->participates('trigger', 'item')
                    ->classes($triggerBase)
                    ->match('boxed')
                        ->case(true)->classes('px-5 py-4 text-secondary bg-page hover:bg-subtle focus-visible:ring-2')->end()
                        ->case(false)->classes('px-0 py-3 text-secondary hover:text-primary focus-visible:ring-offset-0')->end()
                        ->end()
                    ->match('boxed')
                        ->case(true)->classes('group-data-[parity-open=true]:font-bold group-data-[parity-open=true]:text-primary group-data-[parity-open=true]:!bg-subtle')->end()
                        ->case(false)->classes('group-data-[parity-open=true]:font-bold group-data-[parity-open=true]:text-primary')->end()
                        ->end()
                    ->children([
                        Node::make('title', tag: 'span')
                            ->classes('flex-1 text-left')
                            ->attr('itemprop', 'name')->when('faq')->end()
                            ->richText('title', __('Accordion item title...', 'sleak'), []),
                        Node::make('icon', tag: 'span')
                            ->classes($iconClasses.' group-data-[parity-open=true]:rotate-180')
                            ->attrs(['aria-hidden' => 'true'])
                            ->component('heroicon-o-chevron-down')->end(),
                    ]),
                Node::make('panel', tag: 'div')
                    ->participates('panel', 'item')
                    ->attrs(['data-parity-collapse' => true])
                    ->classes('accordion-panel w-full')
                    ->match('boxed')
                        ->case(true)->classes('px-5 pt-0')->end()
                        ->case(false)->classes('px-0 pt-0')->end()
                        ->end()
                    ->match('faq')
                        ->case(true)
                            ->attr('itemprop', 'acceptedAnswer')
                            ->attr('itemscope', true)
                            ->attr('itemtype', 'https://schema.org/Answer')
                            ->end()
                        ->end()
                    ->children([
                        Node::make('inner', tag: 'div')
                            ->classes('leading-relaxed space-y-default space-nested-y-default')
                            ->match('boxed')
                                ->case(true)->classes('py-5')->end()
                                ->case(false)->classes('pb-4')->end()
                                ->end()
                            ->attr('itemprop', 'text')->when('faq')->end()
                            ->slot(),
                    ]),
            ])
            ->toSchema();
    }
}
