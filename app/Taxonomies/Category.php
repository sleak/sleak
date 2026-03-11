<?php

namespace App\Taxonomies;

use App\Utilities\PostFactory;
use App\Support\TermCollection;
use App\Abstracts\BaseTaxonomyModel;
use App\Integrations\AdvancedCustomFields\Acf;

use function App\getImageElement;
use function App\getImageSrcFromId;

/**
 * Model for WordPress built-in category taxonomy.
 * Maps to the standard 'category' taxonomy via TaxonomyFactory.
 */
class Category extends BaseTaxonomyModel
{
    /**
     * Get the taxonomy image ID for the category.
     *
     * @return int|null Image ID or null if no image
     */
    public function imageId(): ?int
    {
        return $this->resolveFromHierarchy(function (Category $category) {
            return $this->normalizeImageId(
                Acf::getTermField('taxonomy_image', $category->id, 'category')
            );
        });
    }

    /**
     * Get the taxonomy image URL for the category.
     *
     * @return string|null Image URL or null if no image
     */
    public function image(): ?string
    {   
        return getImageSrcFromId($this->imageId(), 'full');
    }

    /**
     * Get the taxonomy image element for the category.
     *
     * @param string $size Image size
     * @param array|string $attr Image attributes (array with 'class' key, or string)
     * @return string|null Image element or null if no image
     */
    public function imageElement($size = 'full', $attr = []): ?string
    {
        $imageId = $this->imageId();
        
        if (!$imageId) {
            return null;
        }
        
        return getImageElement($imageId, $size, $attr);
    }

    /**
     * Cache for icon to avoid repeated hierarchy walks
     *
     * @var string|null
     */
    protected ?string $cachedIcon = null;

    /**
     * Flag to track if icon has been cached
     *
     * @var bool
     */
    protected bool $iconCached = false;

    /**
     * Get the taxonomy icon for the category.
     *
     * @return string|null Icon class or null if no icon
     */
    public function icon(): ?string
    {
        if ($this->iconCached) {
            return $this->cachedIcon;
        }

        $icon = $this->resolveFromHierarchy(function (Category $category) {
            return Acf::getTermField('taxonomy_icon', $category->id, 'category');
        });

        $this->cachedIcon = $icon === '' ? null : $icon;
        $this->iconCached = true;
        return $this->cachedIcon;
    }

    /**
     * Cache for color to avoid repeated hierarchy walks
     *
     * @var string|null
     */
    protected ?string $cachedColor = null;

    /**
     * Flag to track if color has been cached
     *
     * @var bool
     */
    protected bool $colorCached = false;

    /**
     * Get the taxonomy color for the category.
     * If the term is a child term, use the color from the first-level parent instead.
     *
     * @return string|null Color or null if no color
     */
    public function color(): ?string
    {
        if ($this->colorCached) {
            return $this->cachedColor;
        }

        $targetCategory = $this;
        
        while (!$targetCategory->isParent()) {
            $parentCategory = $targetCategory->parent();
            
            if (!$parentCategory) {
                $this->cachedColor = null;
                $this->colorCached = true;
                return null;
            }
            
            $targetCategory = $parentCategory;
        }

        $color = Acf::getTermField('taxonomy_color', $targetCategory->id, 'category');
        
        $this->cachedColor = $color === '' ? null : $color;
        $this->colorCached = true;
        return $this->cachedColor;
    }

    /**
     * Get the taxonomy categories for the category.
     * Uses ACF taxonomy_categories field when selected, otherwise returns direct children.
     *
     * @return array Array of WP_Term objects
     */
    public function taxonomyCategories(): array
    {
        $taxonomyCategories = $this->resolveFromHierarchy(function (Category $category) {
            $value = Acf::getTermField('taxonomy_categories', $category->id, 'category');

            return is_array($value) ? $value : [];
        });

        if (!empty($taxonomyCategories)) {
            return $taxonomyCategories;
        }

        $children = static::query()
            ->where('parent', $this->id)
            ->all();

        return $children->map(fn (Category $category) => [
            'term_id' => $category->id,
            'slug'    => $category->slug,
            'name'    => $category->name,
        ])->values()->all();
    }

    /**
     * Get the taxonomy tags for the category.
     *
     * @return array Array of WP_Term objects
     */
    public function taxonomyTags(): array
    {
        $taxonomyTags = $this->resolveFromHierarchy(function (Category $category) {
            $value = Acf::getTermField('taxonomy_tags', $category->id, 'category');

            return is_array($value) ? $value : [];
        });

        return $taxonomyTags ?: [];
    }

    /**
     * Get subcategories for this category.
     *
     * @return \App\Support\TermCollection Collection of Category models
     */
    public function subCategories()
    {
        if (!$this->isParent()) {
            return new TermCollection([]);
        }

        return static::query()
            ->where('parent', $this->id)
            ->all();
    }

    /**
     * Normalize taxonomy image field to an integer ID.
     *
     * @param mixed $imageField
     * @return int|null
     */
    private function normalizeImageId($imageField): ?int
    {
        if (empty($imageField)) {
            return null;
        }

        if (is_array($imageField)) {
            $imageField = $imageField['ID'] ?? $imageField['id'] ?? null;
        }

        if (empty($imageField)) {
            return null;
        }

        return (int) $imageField;
    }
}
