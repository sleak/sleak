<?php

namespace App\View\Composers;

use App\Utilities\PostFactory;
use Roots\Acorn\View\Composer;

class Post extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'partials.page-header',
        'partials.post-types.content',
        'partials.post-types.content-*',
        'entries',
        'entries.*',
    ];

    /**
     * Data to be passed to the view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'title' => $this->title(),
            'entity' => $this->entityModel(),
        ];
    }

    /**
     * Retrieve the post title.
     */
    public function title(): string
    {
        if ($this->view->name() !== 'partials.page-header') {
            return get_the_title();
        }

        if (is_home()) {
            if ($home = get_option('page_for_posts', true)) {
                return get_the_title($home);
            }

            return __('Latest Posts', 'sleak');
        }

        if (is_archive()) {
            return get_the_archive_title();
        }

        if (is_search()) {
            return sprintf(
                /* translators: %s is replaced with the search query */
                __('Search Results for %s', 'sleak'),
                get_search_query()
            );
        }

        if (is_404()) {
            return __('Page not found', 'sleak');
        }

        return get_the_title();
    }

    /**
     * Retrieve the hydrated Place Model for the current post.
     *
     * @return mixed
     */
    public function entityModel(): mixed
    {
        return PostFactory::make(get_post());
    }
}
