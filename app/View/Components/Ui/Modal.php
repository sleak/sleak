<?php

namespace App\View\Components\Ui;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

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
     * The offcanvas title id
     *
     * @var string
     */
    public $titleId;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The modal data ref
         *
         * @var string
         */
        public $dataRef = '',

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
        $this->titleId = $this->titleId();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base modal wrapper classes
        $classes->apply('modal-wrapper');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->dataRef) {
            $attr->add('data-ref', $this->dataRef);
        }

        return $attr->toArray();
    }

    /**
     * Get the title id
     *
     * @return string
     */
    public function titleId():string
    {
        return $this->dataRef . '-title';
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

