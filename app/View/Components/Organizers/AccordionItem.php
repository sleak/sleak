<?php

namespace App\View\Components\Organizers;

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
    }

    /** @return array<string, mixed> */
    public static function compose(): array
    {
        $triggerBase = 'flex w-full items-center justify-between gap-default text-left font-semibold transition-colors duration-200 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-inset focus-visible:ring-offset-0';
        $iconClasses = 'size-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none text-current';

        return Component::make('accordion-item', tag: 'div')
            ->classes('relative')
            ->attrs([
                'data-accordion-item' => '',
                'data-component' => 'accordion-item',
            ])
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
            ->attr('x-init', "registerItem('{panel}', true)")->when('open')->end()
            ->attr('x-init', "registerItem('{panel}', false)")->unless('open')->end()
            ->children([
                Node::make('trigger', tag: 'button')
                    ->uniqueId('trigger')
                    ->attrs(['type' => 'button'])
                    ->classes($triggerBase)
                    ->match('boxed')
                        ->case(true)->classes('px-5 py-4 text-secondary bg-page hover:bg-subtle focus-visible:ring-2')->end()
                        ->case(false)->classes('px-0 py-3 text-secondary hover:text-primary focus-visible:ring-offset-0')->end()
                        ->end()
                    ->attr('aria-controls')->idRef('panel')->end()
                    ->attr('aria-expanded', 'true')->when('open')->end()
                    ->attr('aria-expanded', 'false')->unless('open')->end()
                    ->xOn('click', "toggle('{panel}')")
                    ->xBind('aria-expanded', "isOpen('{panel}') ? 'true' : 'false'")
                    ->match('boxed')
                        ->case(true)->attr('x-bind:class', "{ 'font-bold text-primary !bg-subtle': isOpen('{panel}') }")->end()
                        ->case(false)->attr('x-bind:class', "{ 'font-bold text-primary': isOpen('{panel}') }")->end()
                        ->end()
                    ->children([
                        Node::make('title', tag: 'span')
                            ->classes('flex-1 text-left')
                            ->attr('itemprop', 'name')->when('faq')->end()
                            ->richText('title', __('Accordion item title...', 'sleak'), []),
                        Node::make('icon', tag: 'span')
                            ->classes($iconClasses)
                            ->attrs(['aria-hidden' => 'true'])
                            ->xBind('class', "{ 'rotate-180': isOpen('{panel}') }")
                            ->component('heroicon-o-chevron-down')->end(),
                    ]),
                Node::make('panel', tag: 'div')
                    ->uniqueId('panel')
                    ->attrs(['role' => 'region'])
                    ->attr('aria-labelledby')->idRef('trigger')->end()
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
                    ->xCloak()
                    ->xShow("isOpen('{panel}')")
                    ->attrs(['x-collapse' => true])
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
