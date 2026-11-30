<?php

namespace App\View\Components\Ui\PlaceholderPattern;

use App\View\Concerns\RendersSiblingView;
use Roots\Acorn\View\Component;

class PlaceholderPattern extends Component
{
    use RendersSiblingView;

    /**
     * The unique pattern ID.
     *
     * @var string
     */
    public $patternId;

    /**
     * Create the component instance.
     */
    public function __construct()
    {
        $this->patternId = 'pattern-' . uniqid();
    }
}

