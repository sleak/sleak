<?php

namespace App\PostTypes;

use App\Abstracts\BasePostModel;

class Page extends BasePostModel
{   
    /**
     * Get header type
     *
     * @return string
     */
    public function headerType(): string
    {
        return $this->fields->header_type ?? '';
    }

    /**
     * Get header theme
     *
     * @return string
     */
    public function headerTheme(): string
    {
        return $this->fields->header_theme ?? '';
    }

    /**
     * Get header color
     *
     * @return string
     */
    public function headerColor(): string
    {
        return $this->fields->header_color ?? '';
    }
    
    /**
     * Get content width
     *
     * @return string
     */
    public function contentWidth(): string
    {
        return $this->fields->content_width ?? '';
    }

    /**
     * Get page header layout
     *
     * @return string
     */
    public function pageHeaderLayout(): string
    {
        return $this->fields->page_header_layout ?? '';
    }

    /**
     * Get hide page header
     *
     * @return bool
     */
    public function hasPageHeader(): bool
    {
        return !$this->fields->hide_page_header ?? false;
    }
}

