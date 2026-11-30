<?php

namespace App\View\Components\Navigation\Breadcrumb;

use App\View\Concerns\RendersSiblingView;
use Roots\Acorn\View\Component;

class Breadcrumb extends Component
{
    use RendersSiblingView;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Trail items: label, url, icon, and current. Shared by App\View\Chrome\Breadcrumbs.
         *
         * @var array<int, array{label: string, url: string|null, icon: string|null, current: bool}>|null
         */
        public ?array $breadcrumbs = [],

        /**
         * Horizontal alignment: start, center, or end.
         *
         * @var string
         */
        public string $justify = 'start',
    ) {}
}
