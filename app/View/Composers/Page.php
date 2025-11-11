<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

use App\Integrations\AdvancedCustomFields\Acf;

class Page extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'page',
        'template-document',
    ];

    /**
     * Data to be passed to view before rendering, but after merging.
     *
     * @return array
     */
    public function override()
    {
        return [
            'pageSettings' => $this->pageSettings(),
        ];
    }

    /**
     * Returns the post title.
     *
     * @return string
     */
    public function pageSettings()
    {
        $pageSettings = [
            'contentWidth' => Acf::getField('content_width'),
            'hidePageHeader' => Acf::getField('hide_page_header')
        ];

        return (object) $pageSettings;
    }
}
