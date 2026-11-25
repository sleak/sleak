<?php

namespace App\Integrations\Typesense\Services;

use Sleak\Query\PostEntity;
use App\Integrations\PolylangPro\Polylang;
use App\Integrations\Typesense\Clients\TypesenseClient;
use App\Taxonomies\Category;
use Sleak\Query\PostFactory;
use Sleak\Query\PostQuery;

class TypesenseIndexer
{
    protected TypesenseClient $client;

    public function __construct(TypesenseClient $client)
    {
        $this->client = $client;
    }

    /**
     * Get the default language when Polylang is not active
     *
     * @return string
     */
    protected function getDefaultLanguage(): string
    {
        return Polylang::language();
    }

    /**
     * Get the effective language for a post (Polylang or default)
     *
     * @param int $postId
     * @return string|null
     */
    protected function getPostLanguage(int $postId): ?string
    {
        if (Polylang::isActive()) {
            return Polylang::getPostLanguage($postId);
        }

        return $this->getDefaultLanguage();
    }

    /**
     * Get the effective language for a term (Polylang or default)
     *
     * @param int $termId
     * @return string|null
     */
    protected function getTermLanguage(int $termId): ?string
    {
        if (Polylang::isActive()) {
            return Polylang::getTermLanguage($termId);
        }

        return $this->getDefaultLanguage();
    }

    /**
     * Get languages to index (Polylang list or single default)
     *
     * @return array<string>
     */
    protected function getLanguagesForIndexing(): array
    {
        if (Polylang::isActive()) {
            $languages = Polylang::languagesList();

            return !empty($languages) ? $languages : [$this->getDefaultLanguage()];
        }

        return [$this->getDefaultLanguage()];
    }

    /**
     * Get collection schema for a language
     *
     * @param string $language
     * @return array
     */
    protected function getCollectionSchema(string $language): array
    {
        return [
            'name' => $this->getCollectionName($language),
            'fields' => [
                ['name' => 'id', 'type' => 'string', 'facet' => false], // Typesense requires id to be string
                ['name' => 'document_type', 'type' => 'string', 'facet' => true], // 'post' or 'category'
                ['name' => 'title', 'type' => 'string'],
                ['name' => 'content', 'type' => 'string'],
                ['name' => 'excerpt', 'type' => 'string'],
                ['name' => 'url', 'type' => 'string'],
                ['name' => 'post_type', 'type' => 'string', 'facet' => true],
                ['name' => 'categories', 'type' => 'string[]', 'facet' => true],
                ['name' => 'category_names', 'type' => 'string[]'],
                ['name' => 'tags', 'type' => 'string[]', 'facet' => true],
                ['name' => 'tag_names', 'type' => 'string[]'],
                ['name' => 'thumbnail_id', 'type' => 'int32'],
                ['name' => 'date', 'type' => 'int64'],
            ],
            'default_sorting_field' => 'date',
        ];
    }

    /**
     * Get collection name for a language
     *
     * @param string $language
     * @return string
     */
    public function getCollectionName(string $language): string
    {
        return "sleak_posts_{$language}";
    }

    /**
     * Index a single post
     *
     * @param PostEntity $post
     * @param string|null $language
     * @return bool
     */
    public function indexPost(PostEntity $post, ?string $language = null): bool
    {
        // Skip posts from non-publicly_queryable post types
        if (!$this->isPostTypePubliclyQueryable($post->type)) {
            return false;
        }

        if (!$language) {
            $language = $this->getPostLanguage($post->id);
        }

        if (!$language) {
            return false;
        }

        $document = $this->formatPostDocument($post);
        $collectionName = $this->getCollectionName($language);

        $result = $this->client->indexDocument($collectionName, $document);

        return $result !== null;
    }

    /**
     * Index all posts
     *
     * @param bool $clearFirst
     * @param string|null $postType
     * @param bool $showErrors Include error details for debugging
     * @return array Statistics about indexing
     */
    public function indexAllPosts(bool $clearFirst = false, ?string $postType = null, bool $showErrors = false): array
    {
        $languages = $this->getLanguagesForIndexing();
        $stats = [];

        foreach ($languages as $lang) {
            $stats[$lang] = ['indexed' => 0, 'errors' => 0, 'error_details' => []];
        }

        // Get all posts
        $query = PostQuery::create()->types($postType ?: 'any');
        $posts = $query->get();

        // Group posts by language and filter by publicly_queryable
        $postsByLanguage = array_fill_keys($languages, []);

        foreach ($posts as $post) {
            if (!$this->isPostTypePubliclyQueryable($post->type)) {
                continue;
            }

            $language = $this->getPostLanguage($post->id);

            if ($language && isset($postsByLanguage[$language])) {
                $postsByLanguage[$language][] = $post;
            }
        }

        // Get all categories
        $categories = Category::query()->all();

        // Group categories by language
        $categoriesByLanguage = array_fill_keys($languages, []);

        foreach ($categories as $category) {
            $language = $this->getTermLanguage($category->id);
            if ($language && isset($categoriesByLanguage[$language])) {
                $categoriesByLanguage[$language][] = $category;
            }
        }

        // Process each language
        foreach ($postsByLanguage as $language => $languagePosts) {
            $collectionName = $this->getCollectionName($language);

            // Clear collection if requested
            if ($clearFirst) {
                $this->client->deleteCollection($collectionName);
            }

            // Create collection if it doesn't exist
            $schema = $this->getCollectionSchema($language);
            $this->client->createCollection($collectionName, $schema);

            $allDocuments = [];

            // Add posts
            foreach ($languagePosts as $post) {
                $allDocuments[] = $this->formatPostDocument($post);
            }

            // Add categories
            $languageCategories = $categoriesByLanguage[$language] ?? [];
            foreach ($languageCategories as $category) {
                $allDocuments[] = $this->formatCategoryDocument($category);
            }

            // Batch index all documents (100 per batch)
            $batchSize = 100;
            $batches = array_chunk($allDocuments, $batchSize);

            foreach ($batches as $batch) {
                $result = $this->client->batchIndexDocuments($collectionName, $batch, $showErrors);

                if ($result !== null && isset($result['success']) && $result['success']) {
                    $stats[$language]['indexed'] += $result['imported'] ?? count($batch);
                    $stats[$language]['errors'] += $result['errors'] ?? 0;
                    if (!empty($result['error_details'])) {
                        $stats[$language]['error_details'] = array_merge(
                            $stats[$language]['error_details'],
                            $result['error_details']
                        );
                    }
                } else {
                    $stats[$language]['errors'] += count($batch);
                }
            }
        }

        return $stats;
    }

    /**
     * Delete a post from index
     *
     * @param int $postId
     * @return bool
     */
    public function deletePost(int $postId): bool
    {
        $language = $this->getPostLanguage($postId);

        if (!$language) {
            return false;
        }

        $collectionName = $this->getCollectionName($language);
        // Convert to string since Typesense stores IDs as strings
        $result = $this->client->deleteDocument($collectionName, (string) $postId);

        return $result !== null;
    }

    /**
     * Update a post in index
     *
     * @param int $postId
     * @return bool
     */
    public function updatePost(int $postId): bool
    {
        $post = PostFactory::make($postId);

        if (!$post instanceof PostEntity) {
            return false;
        }

        // Check if post is published
        if ($post->post_status !== 'publish') {
            // If not published, delete from index instead
            return $this->deletePost($postId);
        }

        $record = get_post($postId);

        if ($record instanceof \WP_Post && $record->post_password !== '') {
            return $this->deletePost($postId);
        }

        return $this->indexPost($post);
    }

    /**
     * Index a single category
     *
     * @param Category $category
     * @param string|null $language
     * @return bool
     */
    public function indexCategory(Category $category, ?string $language = null): bool
    {
        if (!$language) {
            $language = $this->getTermLanguage($category->id);
        }

        if (!$language) {
            return false;
        }

        $document = $this->formatCategoryDocument($category);
        $collectionName = $this->getCollectionName($language);

        $result = $this->client->indexDocument($collectionName, $document);

        return $result !== null;
    }

    /**
     * Delete a category from index
     *
     * @param int $categoryId
     * @return bool
     */
    public function deleteCategory(int $categoryId): bool
    {
        $language = $this->getTermLanguage($categoryId);

        if (!$language) {
            return false;
        }

        $collectionName = $this->getCollectionName($language);
        // Categories use 'category_' prefix in Typesense
        $result = $this->client->deleteDocument($collectionName, 'category_' . (string) $categoryId);

        return $result !== null;
    }

    /**
     * Update a category in index
     *
     * @param int $categoryId
     * @return bool
     */
    public function updateCategory(int $categoryId): bool
    {
        $category = Category::find($categoryId);

        if (!$category) {
            // Category doesn't exist, delete from index
            return $this->deleteCategory($categoryId);
        }

        return $this->indexCategory($category);
    }

    /**
     * Format a post as a Typesense document
     *
     * @param PostEntity $post
     * @return array
     */
    protected function formatPostDocument(PostEntity $post): array
    {
        // Extract categories
        $categories = [];
        $categoryNames = [];

        if (method_exists($post, 'getCategories')) {
            /** @phpstan-ignore-next-line */
            $categoryModels = $post->getCategories();
            foreach ($categoryModels as $category) {
                $categories[] = $category->slug ?? '';
                $categoryNames[] = $category->name ?? '';
            }
        }

        // Extract and flatten tags
        $tags = [];
        $tagNames = [];

        if (method_exists($post, 'getTags')) {
            /** @phpstan-ignore-next-line */
            $groupedTags = $post->getTags();
            foreach ($groupedTags as $group) {
                if (isset($group['parentTag']) && $group['parentTag']) {
                    $tags[] = $group['parentTag']->slug ?? '';
                    $tagNames[] = $group['parentTag']->name ?? '';
                }
                if (isset($group['tags']) && is_array($group['tags'])) {
                    foreach ($group['tags'] as $tag) {
                        $tags[] = $tag->slug ?? '';
                        $tagNames[] = $tag->name ?? '';
                    }
                }
            }
        }

        // Get date as Unix timestamp
        $date = 0;
        if (!empty($post->date_gmt)) {
            $date = strtotime($post->date_gmt);
        } elseif (!empty($post->date)) {
            $date = strtotime($post->date);
        }

        return [
            'id' => (string) $post->id, // Typesense requires id to be a string
            'document_type' => 'post',
            'title' => $post->title ?? '',
            'content' => strip_tags($post->content ?? ''),
            'excerpt' => strip_tags($post->excerpt ?? ''),
            'url' => $post->permalink(),
            'post_type' => $post->type ?? '',
            'categories' => array_filter($categories),
            'category_names' => array_filter($categoryNames),
            'tags' => array_filter($tags),
            'tag_names' => array_filter($tagNames),
            'thumbnail_id' => $post->thumbnail_id ?? 0,
            'date' => $date,
        ];
    }

    /**
     * Format a category as a Typesense document
     *
     * @param Category $category
     * @return array
     */
    protected function formatCategoryDocument(Category $category): array
    {
        $excerpt = strip_tags($category->description ?? '');

        return [
            'id' => 'category_' . (string) $category->id, // Prefix to avoid conflicts with post IDs
            'document_type' => 'category',
            'title' => $category->name ?? '',
            'content' => $category->description ?? '',
            'excerpt' => $excerpt,
            'url' => $category->permalink(),
            'post_type' => '', // Not applicable for categories
            'categories' => [$category->slug ?? ''],
            'category_names' => [$category->name ?? ''],
            'tags' => [],
            'tag_names' => [],
            'thumbnail_id' => (int) $category->imageId(),
            'date' => time(),
        ];
    }

    /**
     * Check if a post type is publicly queryable
     *
     * @param string $postType
     * @return bool
     */
    protected function isPostTypePubliclyQueryable(string $postType): bool
    {
        if ($postType === 'page') {
            return true;
        }

        $postTypeObject = get_post_type_object($postType);

        if (!$postTypeObject) {
            return false;
        }

        return (bool) $postTypeObject->publicly_queryable;
    }
}

