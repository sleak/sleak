<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use App\Taxonomies\Category as CategoryModel;

class Category extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'category',
    ];

    /**
     * Data to be passed to the view before rendering.
     *
     * @return array
     */
    public function with()
    {
        $category = $this->category();

        return [
            'category' => $category,
        ];
    }

    /**
     * Get the current category as a Category model.
     *
     * @return CategoryModel|null
     */
    public function category(): ?CategoryModel
    {
        $term = get_queried_object();
        
        if (!$term instanceof \WP_Term) {
            return null;
        }

        return CategoryModel::hydrate($term);
    }
}