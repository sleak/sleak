<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

class Modal extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'modal';

    /**
     * The modal computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The modal size
         * 'xs', 'sm', 'md', 'lg', 'xl'
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The modal title
         *
         * @var string
         */
        public $title = '',

        /**
         * Disable page scrolling when modal is open
         *
         * @var bool
         */
        public $noscroll = true,

        /**
         * Automatically focus first element when modal opens
         *
         * @var bool
         */
        public $autofocus = true,

        /**
         * Enable confirmation mode with accept/reject buttons
         *
         * @var bool
         */
        public $confirmation = false,

        /**
         * Accept button label
         *
         * @var string
         */
        public $acceptLabel = null,

        /**
         * Reject button label
         *
         * @var string
         */
        public $rejectLabel = null,

        /**
         * The modal custom attributes.
         *
         * @var array
         */
        public $atts = false,
    ) {
        $this->attr = $this->buildAttributes();
        $this->acceptLabel = $this->acceptLabel ?? __('Accept', 'sleak');
        $this->rejectLabel = $this->rejectLabel ?? __('Cancel', 'sleak');
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base modal wrapper classes
        $classes->add('modal-wrapper');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.modal');
    }
}

