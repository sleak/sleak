<?php

namespace App\View\Components\Organizers;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Separator extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Alignment of slot relative to separator lines.
         * - center: line – slot – line (default)
         * - start:  slot – line
         * - end:    line – slot
         *
         * @var string
         */
        public $align = 'center',

        /**
         * Line color variant.
         * Available: 100, 200, 300, 400, 500, 600, 700, 800, 900
         *
         * @var int|string
         */
        public $colorShade = 200,

        /**
         * Optional additional classes.
         *
         * @var string|false
         */
        public $class = false,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * Compose component config (DSL configuration).
     *
     * @return array|null
     */
    public static function compose(): ?array
    {
        return Component::make('separator')
            ->meta(element: 'div', slot: 'content')
            ->baseClasses('flex items-center gap-4')
            ->structure(
                Element::div('leftLine')
                    ->classes('h-px flex-1')
                    ->attribute('colorShade')
                        ->variant(100, 'bg-gray-100')
                        ->variant(200, 'bg-gray-200')
                        ->variant(300, 'bg-gray-300')
                        ->variant(400, 'bg-gray-400')
                        ->variant(500, 'bg-gray-500')
                        ->variant(600, 'bg-gray-600')
                        ->variant(700, 'bg-gray-700')
                        ->variant(800, 'bg-gray-800')
                        ->variant(900, 'bg-gray-900')
                        ->default('bg-gray-200')
                        ->end()
                    ->attrs(['aria-hidden' => 'true'])
                    ->conditional('showLeftLine'),
                
                Element::div('content')
                    ->classes('flex-shrink-0')
                    ->slot(),
                
                Element::div('rightLine')
                    ->classes('h-px flex-1')
                    ->attribute('colorShade')
                        ->variant(100, 'bg-gray-100')
                        ->variant(200, 'bg-gray-200')
                        ->variant(300, 'bg-gray-300')
                        ->variant(400, 'bg-gray-400')
                        ->variant(500, 'bg-gray-500')
                        ->variant(600, 'bg-gray-600')
                        ->variant(700, 'bg-gray-700')
                        ->variant(800, 'bg-gray-800')
                        ->variant(900, 'bg-gray-900')
                        ->default('bg-gray-200')
                        ->end()
                    ->attrs(['aria-hidden' => 'true'])
                    ->conditional('showRightLine')
            )
            ->toConfigArray();
    }

    /**
     * Get structure attributes including computed properties.
     *
     * @return array
     */
    protected function getStructureAttributes(): array
    {
        $attributes = parent::getStructureAttributes();
        
        // Add computed properties for conditional rendering
        $attributes['showLeftLine'] = ($this->align ?? 'center') !== 'start';
        $attributes['showRightLine'] = ($this->align ?? 'center') !== 'end';
        
        return $attributes;
    }
}

