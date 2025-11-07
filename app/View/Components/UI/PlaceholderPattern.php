<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;

class PlaceholderPattern extends Component
{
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

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.placeholder-pattern');
    }
}

