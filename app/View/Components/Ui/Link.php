<?php

namespace App\View\Components\Ui;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Link extends BaseComponent
{
    /**
     * Display arrow on the left side.
     *
     * @var bool
     */
    public bool $arrowLeft = false;

    /**
     * Display arrow on the right side.
     *
     * @var bool
     */
    public bool $arrowRight = false;

    /**
     * Whether gap/spacing for decorative arrows applies.
     *
     * @var bool
     */
    public bool $hasArrow = false;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The root element (defaults from DSL meta).
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The link size
         *
         * @var string
         */
        public string $size = 'md',

        /**
         * The link arrow position (left, right, none)
         *
         * @var string|bool
         */
        public $arrow = false,

        /**
         * The link theme color.
         *
         * @var string|null
         */
        public $themeColor = 'default',

        /**
         * The link URL and metadata
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'target' => false,
            'rel' => false,
            'download' => false,
        ],

        /**
         * Whether to underline the link.
         *
         * @var bool
         */
        public $underline = true,

        /**
         * Additional classes
         *
         * @var string|bool
         */
        public $class = false,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * Compose component config (DSL configuration).
     *
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {
        return Component::make('link')
            ->meta(
                element: 'a',
                slot: 'content',
            )
            ->link()

            ->baseClasses(
                'inline-flex items-center font-bold focus:outline-none focus-visible:outline-none'
            )

            ->attribute('themeColor')
                ->variant('primary', 'text-primary-600 hover:text-primary-700 !decoration-primary-500 hover:decoration-primary-600')
                ->variant('secondary', 'text-secondary-600 hover:text-secondary-700 !decoration-secondary-500 hover:decoration-secondary-600')
                ->variant('success', 'text-green-600 hover:text-green-700 !decoration-green-500 hover:decoration-green-600')
                ->variant('warning', 'text-orange-600 hover:text-orange-700 !decoration-orange-500 hover:decoration-orange-600')
                ->variant('danger', 'text-red-600 hover:text-red-700 !decoration-red-500 hover:decoration-red-600')
                ->variant('default', 'text-gray-800 hover:text-black !decoration-primary-500 hover:decoration-primary-600')
                ->end()

            ->attribute('underline')
                ->variant('true', '!underline underline-offset-3 decoration-1 hover:decoration-2 focus-visible:decoration-2 transition-all duration-200 hover:underline-offset-4')
                ->variant('false', '')
                ->end()

            ->matrix('size', 'hasArrow')
                ->when('xs')
                    ->and('true', 'text-xs leading-5 gap-x-1')
                    ->and('false', 'text-xs leading-5')
                ->when('sm')
                    ->and('true', 'text-sm leading-5 gap-x-1.5')
                    ->and('false', 'text-sm leading-5')
                ->when('md')
                    ->and('true', 'leading-6 gap-x-1.5')
                    ->and('false', 'leading-6')
                ->when('lg')
                    ->and('true', 'text-base leading-7 gap-x-2')
                    ->and('false', 'text-base leading-7')
                ->when('xl')
                    ->and('true', 'text-lg leading-7 gap-x-2')
                    ->and('false', 'text-lg leading-7')
                ->end()

            ->mapAttribute('href', 'link.href', 'string')
            ->mapAttribute('title', 'link.title', 'string')
            ->mapAttribute('target', 'link.target', 'string')
            ->mapAttribute('rel', 'link.rel', 'string')
            ->mapAttribute('download', 'link.download', 'string')
            ->mapAttribute('data-arrow-left', 'arrowLeft', 'bool')
            ->mapAttribute('data-arrow-right', 'arrowRight', 'bool')

            ->structure(
                Element::fragment('content')
                    ->children(
                        Element::fragment('label')
                            ->richText('label', __('Link text...', 'sleak'), []),
                    )
                    ->slot()
            )
            ->toConfigArray();
    }

    /**
     * {@inheritdoc}
     */
    protected function initialize(...$args): void
    {
        parent::initialize(...$args);

        if ($this->themeColor === null || $this->themeColor === '' || $this->themeColor === false) {
            $this->themeColor = 'default';
        }

        $this->normalizeArrow();
        $this->hasArrow = $this->arrowLeft || $this->arrowRight;
    }

    protected function normalizeArrow(): void
    {
        $value = $this->arrow;

        if (is_string($value)) {
            $value = strtolower($value);
        }

        $this->arrowLeft = in_array($value, ['left'], true);
        $this->arrowRight = in_array($value, ['right', true], true);
    }
}
