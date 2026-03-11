<?php

namespace App\Abstracts;

use App\Integrations\AdvancedCustomFields\Acf;
use App\Abstracts\BaseQueryBuilder;
use App\Utilities\General;
use App\Taxonomies\Category;
use App\Taxonomies\Tag;
use WP_Post;

abstract class BasePostModel
{
    /**
     * Cache for post type slugs by model class
     *
     * @var array<string, string>
     */
    protected static array $postTypeCache = [];

    /**
     * The model's attributes
     *
     * @var array
     */
    protected $attributes = [];

    /**
     * The original WP_Post object
     *
     * @var WP_Post|null
     */
    protected $originalPost = null;

    /**
     * Whether to include ACF fields
     *
     * @var bool
     */
    protected $withFields = true;

    /**
     * Whether to include meta fields
     *
     * @var bool
     */
    protected $withMeta = true;

    /**
     * Create a new model instance
     *
     * @param array $attributes
     * @param WP_Post|null $originalPost
     */
    public function __construct(array $attributes = [], ?WP_Post $originalPost = null)
    {
        $this->attributes = $attributes;
        $this->originalPost = $originalPost;
    }

    /**
     * Get the post type slug
     * Automatically reads from the PostType class in the same namespace
     *
     * @return string
     */
    public static function getPostType(): string
    {
        $modelClass = static::class;
        
        // Check cache first
        if (isset(self::$postTypeCache[$modelClass])) {
            return self::$postTypeCache[$modelClass];
        }
        
        // Get the current model's namespace (e.g., App\PostTypes\Places)
        $namespace = substr($modelClass, 0, strrpos($modelClass, '\\'));
        
        // Construct the PostType class name (e.g., App\PostTypes\Places\PostType)
        $postTypeClass = $namespace . '\\PostType';
        
        $postType = null;
        
        // Use reflection to get the post_type_slug property
        if (class_exists($postTypeClass)) {
            try {
                $reflection = new \ReflectionClass($postTypeClass);
                
                $postType = $reflection->getStaticPropertyValue('post_type_slug');
            } catch (\ReflectionException $e) {
                // Fall through to fallback
            }
        }
        
        // Fallback: derive from class name if PostType class doesn't exist
        if (!$postType) {
            $className = substr($modelClass, strrpos($modelClass, '\\') + 1);
            $postType = strtolower($className);
        }
        
        // Cache the result
        self::$postTypeCache[$modelClass] = $postType;
        
        return $postType;
    }

    /**
     * Create a new query builder instance
     *
     * @return BaseQueryBuilder
     */
    public static function query(): BaseQueryBuilder
    {
        $queryBuilder = new BaseQueryBuilder(static::class);

        return $queryBuilder;
    }

    /**
     * Find a post by ID
     *
     * @param int $id Post ID
     * @param bool $withFields Whether to include ACF fields
     * @param bool $withMeta Whether to include meta fields
     * @param bool $withContent Whether to process content (skip to avoid infinite loops)
     * @return static|null Post model or null if not found
     */
    public static function find($id, bool $withFields = true, bool $withMeta = true, bool $withContent = true): ?static
    {
        $post = get_post($id);
        $postType = static::getPostType();

        if (!$post || $post->post_type !== $postType) {
            return null;
        }

        return static::hydrate($post, $withFields, $withMeta, $withContent);
    }

    /**
     * Find a post by ID or throw an exception
     *
     * @param int $id Post ID
     * @return static Post model
     * @throws \Exception
     */
    public static function findOrFail($id): static
    {
        $post = static::find($id);

        if (!$post) {
            throw new \Exception("Post with ID {$id} not found.");
        }

        return $post;
    }

    /**
     * Hydrate a WP_Post object into a model instance
     *
     * @param WP_Post $post WordPress post object
     * @param bool $withFields Whether to include ACF fields
     * @param bool $withMeta Whether to include meta fields
     * @param bool $withContent Whether to process content (skip to avoid infinite loops)
     * @return static Model instance
     */
    public static function hydrate(WP_Post $post, bool $withFields = true, bool $withMeta = true, bool $withContent = true): static
    {
        // Skip content processing if $withContent is false to avoid infinite loops
        $content = $withContent ? apply_filters('the_content', $post->post_content) : $post->post_content;
        $excerpt = get_the_excerpt($post);

        // Get formatted dates using WordPress functions
        $date = get_the_date('', $post);
        $date_gmt = get_post_time('c', true, $post); // GMT date in ISO 8601 format
        $modified = get_the_modified_date('', $post);
        $modified_gmt = get_post_modified_time('c', true, $post); // GMT modified date in ISO 8601 format

        $data = [
            'id' => $post->ID,
            'title' => $post->post_title,
            'slug' => $post->post_name,
            'content' => $content,
            'excerpt' => $excerpt,
            'status' => $post->post_status,
            'type' => $post->post_type,
            'author' => $post->post_author,
            'date' => $post->post_date,
            'date_formatted' => $date,
            'date_gmt' => $date_gmt,
            'modified' => $post->post_modified,
            'modified_formatted' => $modified,
            'modified_gmt' => $modified_gmt,
            'parent' => $post->post_parent,
            'menu_order' => $post->menu_order,
            'comment_count' => $post->comment_count,
        ];

        // Add featured image if available
        $thumbnailId = get_post_thumbnail_id($post->ID);

        if ($thumbnailId) {
            $data['thumbnail_id'] = $thumbnailId;
        }

        // Add ACF fields if enabled
        $fieldsArray = [];
        if ($withFields) {
            $fieldsArray = Acf::getFields($post->ID);

            if (!$fieldsArray) {
                $fieldsArray = [];
            }

            if ($fieldsArray) {
                // Convert fields array to object for object property access
                $data['fields'] = static::arrayToObject($fieldsArray);
            }
        }

        // Add meta fields if enabled (excluding ACF field references)
        if ($withMeta) {
            $meta = get_post_meta($post->ID);
            
            // Filter out ACF-related meta keys
            $filteredMeta = array_filter($meta, function ($value, $key) use ($fieldsArray, $meta) {
                return !General::isAcfMetaKey($key, $meta, $fieldsArray);
            }, ARRAY_FILTER_USE_BOTH);
            
            $metaArray = array_map(function ($metaArray) {
                return count($metaArray) === 1 ? $metaArray[0] : $metaArray;
            }, $filteredMeta);
            
            // Convert meta array to object for object property access
            $data['meta'] = static::arrayToObject($metaArray);
        }

        // Allow child classes to customize hydration
        $transformedData = static::transform($data, $post);

        // Create model instance
        $model = new static($transformedData, $post);
        $model->withFields = $withFields;
        $model->withMeta = $withMeta;

        return $model;
    }

    /**
     * Transform the hydrated data (can be overridden in child classes)
     *
     * @param array $data Hydrated data
     * @param WP_Post $post Original post object
     * @return array Transformed data
     */
    protected static function transform(array $data, WP_Post $post): array
    {
        // Default implementation - just return data as-is
        // Override in child classes if custom transformation is needed
        return $data;
    }

    /**
     * Custom query scope: Filter by published status
     * Available on all post type models
     * 
     * @param BaseQueryBuilder $query
     * @return BaseQueryBuilder
     */
    public static function scopePublished(BaseQueryBuilder $query): BaseQueryBuilder
    {
        return $query->where('post_status', 'publish');
    }

    /**
     * Convert an array to an object recursively
     * Numeric arrays (like repeaters) remain as arrays
     * Associative arrays are converted to objects
     *
     * @param array $array Array to convert
     * @return \stdClass|array Object representation of associative arrays, or array for numeric arrays
     */
    protected static function arrayToObject(array $array)
    {
        // Check if this is a numeric array (like a repeater field)
        // Numeric arrays have sequential numeric keys starting from 0
        $isNumericArray = array_keys($array) === range(0, count($array) - 1);
        
        if ($isNumericArray) {
            // Keep numeric arrays as arrays, but recursively process their values
            return array_map(function ($value) {
                if (is_array($value)) {
                    return static::arrayToObject($value);
                }
                return $value;
            }, $array);
        }
        
        // Convert associative arrays to objects
        $object = new \stdClass();
        
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                // Recursively convert nested arrays
                $object->{$key} = static::arrayToObject($value);
            } else {
                $object->{$key} = $value;
            }
        }
        
        return $object;
    }

    /**
     * Get an attribute from the model
     *
     * @param string $key
     * @return mixed
     */
    public function getAttribute($key)
    {
        return $this->attributes[$key] ?? null;
    }

    /**
     * Set an attribute on the model
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function setAttribute($key, $value)
    {
        $this->attributes[$key] = $value;
    }

    /**
     * Get a dynamic attribute
     *
     * @param string $key
     * @return mixed
     */
    public function __get($key)
    {
        return $this->getAttribute($key);
    }

    /**
     * Set a dynamic attribute
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function __set($key, $value)
    {
        $this->setAttribute($key, $value);
    }

    /**
     * Check if an attribute exists
     *
     * @param string $key
     * @return bool
     */
    public function __isset($key)
    {
        return isset($this->attributes[$key]);
    }

    /**
     * Unset an attribute
     *
     * @param string $key
     * @return void
     */
    public function __unset($key)
    {
        unset($this->attributes[$key]);
    }

    /**
     * Convert the model to an array
     *
     * @return array
     */
    public function toArray(): array
    {
        return $this->attributes;
    }

    /**
     * Refresh the model from the database
     *
     * @return static
     */
    public function refresh(): static
    {
        if (!$this->originalPost) {
            return $this;
        }

        $refreshed = static::hydrate($this->originalPost, $this->withFields, $this->withMeta);
        $this->attributes = $refreshed->attributes;

        return $this;
    }

    /**
     * Get the original WP_Post object
     *
     * @return WP_Post|null
     */
    public function getOriginalPost(): ?WP_Post
    {
        return $this->originalPost;
    }

    /**
     * Get the permalink for the post
     *
     * @return string
     */
    public function permalink(): string
    {
        return get_permalink($this->id);
    }

    /**
     * Check if the post has a featured image
     *
     * @return bool
     */
    public function hasImage(): bool
    {
        return !empty($this->thumbnail_id);
    }

    /**
     * Get the featured image HTML or URL
     *
     * @param string|array $size Image size (thumbnail, medium, large, full, or array)
     * @param array $attr Image attributes (class, alt, etc.)
     * @param bool $urlOnly If true, return only the URL instead of HTML
     * @return string|null Image HTML or URL, or null if no image
     */
    public function image($size = 'full', array $attr = [], bool $urlOnly = false): ?string
    {
        if (!$this->hasImage()) {
            return null;
        }

        $attachmentId = $this->thumbnail_id;

        if ($urlOnly) {
            return wp_get_attachment_image_url($attachmentId, $size) ?? '';
        }

        // Merge default attributes with provided ones
        $defaultAttr = [
            'class' => $attr['class'] ?? '',
        ];

        // Merge any other attributes (class is already handled above)
        $imageAttr = array_merge($defaultAttr, array_diff_key($attr, ['class']));

        return wp_get_attachment_image($attachmentId, $size, false, $imageAttr);
    }

    /**
     * Get the image URL for the post
     *
     * @return string
     */
    public function imageUrl(): string
    {
        return $this->image('full', [], true) ?? '';
    }

    /**
     * Get the categories assigned to this post (WordPress category taxonomy).
     *
     * @return array<Category>
     */
    public function getCategories(): array
    {
        $terms = wp_get_post_terms($this->id, 'category');

        if (is_wp_error($terms) || empty($terms)) {
            return [];
        }

        return array_map(fn ($term) => Category::hydrate($term), $terms);
    }

    /**
     * Get the tags assigned to this post (WordPress post_tag taxonomy).
     *
     * @return array<array{parentTag?: \App\Taxonomies\Tag|null, tags?: array<\App\Taxonomies\Tag>}>
     */
    public function getTags(): array
    {
        $terms = wp_get_post_terms($this->id, 'post_tag');

        if (is_wp_error($terms) || empty($terms)) {
            return [];
        }

        $tags = array_map(fn ($term) => Tag::hydrate($term), $terms);

        return [['parentTag' => null, 'tags' => $tags]];
    }

    /**
     * Get the author display name of the post
     *
     * @return string
     */
    public function authorDisplayName(): string
    {
        $authorId = $this->author ?? 0;
        
        if (!$authorId) {
            return '';
        }
        
        $user = get_userdata($authorId);
        
        return $user ? $user->display_name : '';
    }

    /**
     * Get the author avatar HTML
     *
     * @param array $attr Image attributes (class, etc.)
     * @param int $size Avatar size in pixels
     * @return string Avatar HTML
     */
    public function authorAvatar(array $attr = [], int $size = 64): string
    {
        $authorId = $this->author ?? 0;
        $alt = $this->authorDisplayName();
        
        return get_avatar($authorId, $size, '', $alt, $attr);
    }

    /**
     * Get the updated at date
     *
     * @return string|null
     */
    public function updatedAt(): ?string
    {
        return $this->modified_gmt;
    }

    /**
     * Get the updated at date formatted
     *
     * @return string
     */
    public function updatedAtFormatted(): string
    {
        return date_i18n(get_option('date_format'), strtotime($this->modified_gmt));
    }
}

