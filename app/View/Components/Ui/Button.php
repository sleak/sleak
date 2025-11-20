<?php

namespace App\View\Components\Ui;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;
use App\Utilities\General;

class Button extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'button';

    /**
     * The button computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The button config.
     *
     * @var array
     */
    protected $config;

    /**
     * The common config.
     *
     * @var array
     */
    protected $commonConfig;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The button element.
         *
         * @var string
         */
        public $element = 'button',

        /**
         * The button theme type.
         *
         * @var string
         */
        public $themeType = 'solid',

        /**
         * The button theme color
         *
         * @var string
         */
        public $themeColor = false,

        /**
         * The button size
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The button chevron
         *
         * @var string|bool
         */
        public $chevron = false,

        /**
         * The button pill
         *
         * @var bool
         */
        public $pill = false,

        /**
         * The button type
         *
         * @var string
         */
        public $type = false,

        /**
         * The button link
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'target' => false,
            'rel' => false,
            'download' => false
        ],

        /**
         * The button class
         *
         * @var string
         */
        public $class = false,

        /**
         * The button custom attributes.
         *
         * @var array
         */
        public $atts = false,
    ) {
        $this->config = config('components.button', []);
        $this->commonConfig = config('components.common', []);
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base button classes
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        // Theme type and color combinations
        $colorKey = $this->themeColor ?: 'default';
        if (isset($this->config['themeColor'][$colorKey][$this->themeType])) {
            $classes->apply($this->config['themeColor'][$colorKey][$this->themeType]);
        }

        // Pill styling
        $pillKey = $this->pill ? 'true' : 'false';
        if (isset($this->config['pill'][$pillKey])) {
            $classes->apply($this->config['pill'][$pillKey]);
        }

        // Size mapping
        if ($this->size && isset($this->config['size'][$this->size])) {
            $classes->apply($this->config['size'][$this->size]);
        }

        // Chevron styling
        if ($this->chevron && isset($this->config['chevron'])) {
            $classes->apply($this->config['chevron']);
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->type) {
            $attr->add('type', $this->type);
        }

        if (gettype($this->link) === 'string') {
            $this->link = General::buildLink($this->link);
        } else {
            $this->link = (object) ($this->link ?: []);
        }

        /** @var object $link */
        $link = $this->link;

        if (isset($link->href) && $link->href) {
            $attr->add('href', $link->href);
            $attr->add('role', 'button');
            $attr->remove('type');

            $this->element = 'a';
        }

        if (isset($link->url) && $link->url) {
            $attr->add('href', $link->url);

            $attr->add('role', 'button');
            $attr->remove('type');

            $this->element = 'a';
        }

        if (isset($link->title) && $link->title) {
            $attr->add('title', $link->title);
        }

        if (isset($link->target) && $link->target) {
            $attr->add('target', $link->target);
        }

        if (isset($link->rel) && $link->rel) {
            $attr->add('rel', $link->rel);
        }

        if (isset($link->download) && $link->download) {
            $attr->add('download', $link->download);
        }

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->chevron) {
            $attr->add('data-chevron', true);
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
        return $this->view('components.ui.button');
    }
}