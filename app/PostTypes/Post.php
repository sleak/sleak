<?php

namespace App\PostTypes;

use App\Taxonomies\Category;
use App\Taxonomies\Tag;
use Sleak\Query\PostEntity;

class Post extends PostEntity
{
    /**
     * @return array<int, Category>
     */
    public function getCategories(): array
    {
        return $this->terms('category')->all();
    }

    /**
     * @return array<int, array{parentTag: Tag|null, tags: array<int, Tag>}>
     */
    public function getTags(): array
    {
        $tags = $this->terms('post_tag')->all();

        if ($tags === []) {
            return [];
        }

        return [['parentTag' => null, 'tags' => $tags]];
    }
}

