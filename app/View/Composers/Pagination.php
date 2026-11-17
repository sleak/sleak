<?php

namespace App\View\Composers;

use Log1x\Pagi\PagiFacade as Pagi;
use Roots\Acorn\View\Composer;

class Pagination extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'home',
        'features.search.page',
        'category',
        'tag',
        'index',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'pagination' => $this->pagination(),
        ];
    }

    public function pagination()
    {
        $pagination = Pagi::build();

        return $pagination->links('partials.pagination');
    }
}
