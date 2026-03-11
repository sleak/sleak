<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Main extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'layouts.main',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        $headerSettings = apply_filters('sleak/header/settings', [], get_queried_object());
        $isHeaderTransparent = ($headerSettings['type'] ?? 'solid') === 'transparent';

        // Build classes using ClassFactory
        $classes = new ClassFactory();
        if ($isHeaderTransparent) {
            $classes->apply('header-transparent');
        }

        // Build attributes using AttributeFactory
        $attributes = new AttributeFactory();
        $attributes->add('id', 'main');
        $attributes->add('class', $classes->get());

        return [
            'mainAttributes' => $attributes->get(),
        ];
    }
}
