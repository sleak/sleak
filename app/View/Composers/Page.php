<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use App\Utilities\PostFactory;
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
        'template-full-width',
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
            'page' => $this->pageModel(),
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

    /**
     * Returns the page model.
     *
     * @return \App\Abstracts\BasePostModel
     */
    public function pageModel()
    {
        return PostFactory::make(get_post());
    }
}