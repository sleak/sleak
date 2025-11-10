<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as BaseCollection;

class PostCollection extends BaseCollection
{
    /**
     * Paginate the collection
     *
     * @param int $perPage Number of items per page
     * @param int|null $page Current page number (defaults to 1)
     * @param string $pageName Page name for pagination
     * @return LengthAwarePaginator
     */
    public function paginate($perPage = 15, $page = null, $pageName = 'page')
    {
        // Get page from parameter or request, default to 1
        if ($page === null) {
            if (function_exists('request') && request()) {
                $page = request()->input($pageName, 1);
            } else {
                $page = isset($_GET[$pageName]) ? (int) $_GET[$pageName] : 1;
            }
        }
        $page = (int) $page;

        $items = $this->forPage($page, $perPage)->values();
        $total = $this->count();

        // Get current URL for pagination links
        $path = '/';
        if (function_exists('request') && request()) {
            $path = request()->url();
        } elseif (isset($_SERVER['REQUEST_URI'])) {
            $path = strtok($_SERVER['REQUEST_URI'], '?');
        }

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => $path,
                'pageName' => $pageName,
            ]
        );
    }
}

