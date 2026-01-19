<?php

namespace App\PostTypes;

use App\Abstracts\BasePostModel;

class Page extends BasePostModel
{   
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
     * Get hide page header
     *
     * @return bool
     */
    public function hasPageHeader(): bool
    {
        return !$this->fields->hide_page_header ?? false;
    }
}

