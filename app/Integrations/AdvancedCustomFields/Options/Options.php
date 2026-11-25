<?php

namespace App\Integrations\AdvancedCustomFields\Options;

use App\Integrations\AdvancedCustomFields\Options\Partials\Header;
use App\Integrations\AdvancedCustomFields\Options\Partials\Footer;
use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Options as Field;

class Options extends Field
{
    /**
     * The option page menu name.
     *
     * @var string
     */
    public $name = 'Theme Options';

    /**
     * The option page menu slug.
     *
     * @var string
     */
    public $slug = 'theme-options';

    /**
     * The option page document title.
     *
     * @var string
     */
    public $title = 'Theme Options';

    /**
     * The option page permission capability.
     *
     * @var string
     */
    public $capability = 'edit_theme_options';

    /**
     * The option page menu position.
     *
     * @var int
     */
    public $position = PHP_INT_MAX;

    /**
     * The option page visibility in the admin menu.
     *
     * @var boolean
     */
    public $menu = true;

    /**
     * The slug of another admin page to be used as a parent.
     *
     * @var string
     */
    public $parent = null;

    /**
     * The option page menu icon.
     *
     * @var string
     */
    public $icon = null;

    /**
     * Redirect to the first child page if one exists.
     *
     * @var boolean
     */
    public $redirect = true;

    /**
     * The post ID to save and load values from.
     *
     * @var string|int
     */
    public $post = 'options';

    /**
     * The option page autoload setting.
     *
     * @var bool
     */
    public $autoload = true;

    /**
     * The additional option page settings.
     *
     * @var array
     */
    public $settings = [];

    /**
     * Localized text displayed on the submit button.
     */
    public function updateButton(): string
    {
        return __('Update', 'acf');
    }

    /**
     * Localized text displayed after form submission.
     */
    public function updatedMessage(): string
    {
        return __('Theme Options Updated', 'acf');
    }

    /**
     * The option page field group.
     */
    public function fields(): array
    {
        $options = Builder::make('options');

        $options
            ->addTab('header', [
                'label' => __('Header', 'sleak'),
                'placement' => 'left',
            ])
                ->addFields($this->get(Header::class))

            ->addTab('footer', [
                'label' => __('Footer', 'sleak'),
                'placement' => 'left',
            ])
                ->addFields($this->get(Footer::class));

        $fields = $options->build();

        return $fields;
    }
}
