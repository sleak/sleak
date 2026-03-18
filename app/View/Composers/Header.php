<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use App\Core\Header as CoreHeader;
use App\Integrations\PolylangPro\Polylang;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Header extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'layouts.header',
    ];

    /**
     * Cached header settings for the current request.
     *
     * @var array|null
     */
    protected $headerSettings = null;

    /**
     * The core header service.
     *
     * @var CoreHeader
     */
    protected $header;

    /**
     * Create the composer instance.
     *
     * @param CoreHeader $header
     * @return void
     */
    public function __construct(CoreHeader $header)
    {
        $this->header = $header;
    }

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        $this->headerSettings = $this->getHeaderSettings();

        return [
            'homeUrl' => $this->homeUrl(),
            'isTransparent' => $this->headerSettings['type'] === 'transparent',
            'hasHeaderTop' => $this->header->hasHeaderTopContent(),
            'headerTopContent' => $this->header->getHeaderTopContent(),
            'headerWrapperAttributes' => $this->buildHeaderWrapperAttributes(),
            'headerElementClasses' => $this->buildHeaderElementClasses(),
            'headerInnerClasses' => $this->buildHeaderInnerClasses(),
        ];
    }

    /**
     * Get header settings from filter (cached per request).
     *
     * @param mixed $page
     * @return array
     */
    protected function getHeaderSettings(): array
    {
        return apply_filters('sleak/header/settings', [], get_queried_object());
    }

    /**
     * Build header wrapper attributes including x-data and class.
     *
     * @param mixed $page
     * @return string
     */
    protected function buildHeaderWrapperAttributes(): string
    {
        $isTransparent = $this->headerSettings['type'] === 'transparent';
        $isDark = $this->headerSettings['theme'] === 'dark';
        $headerColor = $this->headerSettings['color'];

        $wrapperClasses = new ClassFactory();
        $wrapperClasses->add('relative');

        $wrapperAttributes = new AttributeFactory();
        $wrapperAttributes->add('class', $wrapperClasses->get());
        
        $headerColorValue = $headerColor !== 'none' && $headerColor !== '' ? "'{$headerColor}'" : 'null';
        $hasHeaderTop = $this->header->hasHeaderTopContent();
        $xDataValue = sprintf('header(%s, %s, %s, %s)', 
            $isTransparent ? 'true' : 'false', 
            $isDark ? 'true' : 'false',
            $headerColorValue,
            $hasHeaderTop ? 'true' : 'false'
        );
        $wrapperAttributes->add('x-data', $xDataValue);

        return $wrapperAttributes->get();
    }

    /**
     * Build header element classes.
     *
     * @param mixed $page
     * @return string
     */
    protected function buildHeaderElementClasses(): string
    {
        $isTransparent = $this->headerSettings['type'] === 'transparent';

        $headerClasses = new ClassFactory();
        $headerClasses->add('transition-all motion-reduce:transition-none duration-300');
        
        if ($isTransparent) {
            $headerClasses->add('fixed top-0 left-0 right-0 z-50');
        } else {
            $headerClasses->add('relative');
        }

        return $headerClasses->get();
    }

    /**
     * Build header inner div classes.
     *
     * @param mixed $page
     * @return string
     */
    protected function buildHeaderInnerClasses(): string
    {
        $isTransparent = $this->headerSettings['type'] === 'transparent';
        $isDark = $this->headerSettings['theme'] === 'dark';
        $headerColor = $this->headerSettings['color'];

        $innerClasses = new ClassFactory();
        $innerClasses->add('transition-all motion-reduce:transition-none duration-300 py-4 lg:py-3 border-gray-300/30');
        
        if ($isDark) {
            $innerClasses->add('alternate');

            if (! $isTransparent) {
                $innerClasses->add('bg-white');
            }
        }

        // Add header color class when solid (not transparent) - for initial state
        if ($headerColor !== 'none' && $headerColor !== '' && ! $isTransparent) {
            $innerClasses->add($headerColor);
        }

        return $innerClasses->get();
    }

    /**
     * Get the home URL.
     *
     * @return string
     */
    public function homeUrl()
    {
        $homeUrl = get_home_url('/');

        if (Polylang::isActive()) {
            $homeUrl = Polylang::homeUrl();
        }

        return $homeUrl;
    }

}