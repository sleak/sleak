<?php

namespace App\Integrations\AdvancedCustomFields\Options\Partials;

use Log1x\AcfComposer\Partial;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Footer extends Partial
{
    /**
     * The partial field group.
     *
     * @return \StoutLogic\AcfBuilder\FieldsBuilder
     */
    public function fields()
    {
        $settings = new FieldsBuilder(__('Footer', 'sleak'));
        $menus = $this->menus();

        foreach (range(1, 4) as $column) {
            $settings
                ->addGroup("footer_column_{$column}")
                    ->setLabel(sprintf(
                        /* translators: %d: footer column number */
                        __('Column %d', 'sleak'),
                        $column
                    ))
                    ->addText("footer_column_{$column}_heading")
                        ->setLabel(__('Heading', 'sleak'))
                    ->addSelect("footer_column_{$column}_menu", [
                        'allow_null' => 1,
                    ])
                        ->setLabel(__('Menu', 'sleak'))
                        ->setChoices($menus)
                ->endGroup();
        }

        return $settings;
    }

    /**
     * Menus available when the field group is built.
     *
     * @return array<int, string>
     */
    protected function menus(): array
    {
        if (! function_exists('wp_get_nav_menus')) {
            return [];
        }

        $choices = [];

        foreach (wp_get_nav_menus() as $menu) {
            $choices[(string) $menu->term_id] = $menu->name;
        }

        return $choices;
    }
}
