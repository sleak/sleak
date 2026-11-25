<?php

namespace App\View\Components\Ui;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class Dialog extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'dialog';

    /**
     * The dialog computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The dialog title id
     *
     * @var string
     */
    public $titleId;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The dialog data ref
         *
         * @var string
         */
        public $dataRef = '',

        /**
         * The dialog size
         * 'xs', 'sm', 'md', 'lg', 'xl', 'xxl'
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The dialog title
         *
         * @var string
         */
        public $title = '',

        /**
         * Disable page scrolling when dialog is open
         *
         * @var bool
         */
        public $noscroll = true,

        /**
         * Automatically focus first element when dialog opens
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
         * The dialog custom attributes.
         *
         * @var array
         */
        public $atts = false,
    ) {
        $this->ensureRef();
        $this->attr = $this->buildAttributes();
        $this->acceptLabel = $this->acceptLabel ?? __('Accept', 'sleak');
        $this->rejectLabel = $this->rejectLabel ?? __('Cancel', 'sleak');
        $this->titleId = $this->titleId();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        $classes->apply('dialog-wrapper');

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
    public function titleId(): string
    {
        $this->ensureRef();

        return $this->dataRef.'-title';
    }

    protected function ensureRef(): void
    {
        if ($this->dataRef === '' || $this->dataRef === null) {
            $this->dataRef = 'dialog-'.substr(uniqid(), -8);
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.dialog');
    }
}
