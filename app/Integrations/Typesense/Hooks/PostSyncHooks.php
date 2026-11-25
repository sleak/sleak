<?php

namespace App\Integrations\Typesense\Hooks;

use App\Integrations\Typesense\Services\TypesenseIndexer;
use Illuminate\Support\Facades\Log;

class PostSyncHooks
{
    protected TypesenseIndexer $indexer;

    public function __construct(TypesenseIndexer $indexer)
    {
        $this->indexer = $indexer;
        $this->registerHooks();
    }

    /**
     * Register WordPress hooks
     *
     * @return void
     */
    protected function registerHooks(): void
    {
        // Hook into post save (priority 20, after Polylang)
        add_action('save_post', [$this, 'onPostSave'], 20, 2);

        // Hook into post delete
        add_action('before_delete_post', [$this, 'onPostDelete'], 10, 1);

        // Hook into term assignment (when categories/tags are updated)
        add_action('set_object_terms', [$this, 'onSetObjectTerms'], 20, 4);

        // Hook into category term save (create and edit)
        add_action('created_term', [$this, 'onTermSave'], 20, 3);
        add_action('edited_term', [$this, 'onTermSave'], 20, 3);

        // Hook into category term delete
        add_action('delete_term', [$this, 'onTermDelete'], 10, 3);
    }

    /**
     * Handle post save
     *
     * @param int $postId
     * @param \WP_Post $post
     * @return void
     */
    public function onPostSave(int $postId, $post): void
    {
        // Skip autosaves and revisions
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (wp_is_post_revision($postId) || $post->post_status === 'auto-draft') {
            return;
        }

        $types = config('typesense.post_types', []);

        if (! in_array($post->post_type, (array) $types, true)) {
            return;
        }

        // Only sync published posts
        if ($post->post_status !== 'publish') {
            // If post was published before and now isn't, delete from index
            $this->indexer->deletePost($postId);
            return;
        }

        Log::info("Typesense: Syncing post {$postId}");

        try {
            $this->indexer->updatePost($postId);
        } catch (\Exception $e) {
            Log::error("Typesense: Failed to sync post {$postId} on save: " . $e->getMessage());
        }
    }

    /**
     * Handle post delete
     *
     * @param int $postId
     * @return void
     */
    public function onPostDelete(int $postId): void
    {
        try {
            $this->indexer->deletePost($postId);
        } catch (\Exception $e) {
            Log::error("Typesense: Failed to delete post {$postId} from index: " . $e->getMessage());
        }
    }

    /**
     * Handle term assignment (categories/tags updated)
     *
     * @param int $objectId
     * @param array $terms
     * @param array $ttIds
     * @param string $taxonomy
     * @return void
     */
    public function onSetObjectTerms(int $objectId, array $terms, array $ttIds, string $taxonomy): void
    {
        // Only handle categories and tags taxonomies
        if (! in_array($taxonomy, ['category', 'post_tag'], true)) {
            return;
        }

        $post = get_post($objectId);

        if (! $post) {
            return;
        }

        $types = config('typesense.post_types', []);

        if (! in_array($post->post_type, (array) $types, true)) {
            return;
        }

        // Only sync published posts
        if ($post->post_status !== 'publish') {
            return;
        }

        try {
            $this->indexer->updatePost($objectId);
        } catch (\Exception $e) {
            Log::error("Typesense: Failed to sync post {$objectId} after term update: " . $e->getMessage());
        }
    }

    /**
     * Handle term save (create and edit) - only for categories taxonomy
     *
     * @param int $termId
     * @param int $termTaxonomyId
     * @param string $taxonomy
     * @return void
     */
    public function onTermSave(int $termId, int $termTaxonomyId, string $taxonomy): void
    {
        // Only handle WordPress category taxonomy
        if ($taxonomy !== 'category') {
            return;
        }

        Log::info("Typesense: Syncing category {$termId}");

        try {
            $this->indexer->updateCategory($termId);
        } catch (\Exception $e) {
            Log::error("Typesense: Failed to sync category {$termId} on save: " . $e->getMessage());
        }
    }

    /**
     * Handle term delete - only for categories taxonomy
     *
     * @param int $termId
     * @param int $termTaxonomyId
     * @param string $taxonomy
     * @return void
     */
    public function onTermDelete(int $termId, int $termTaxonomyId, string $taxonomy): void
    {
        // Only handle WordPress category taxonomy
        if ($taxonomy !== 'category') {
            return;
        }

        try {
            $this->indexer->deleteCategory($termId);
        } catch (\Exception $e) {
            Log::error("Typesense: Failed to delete category {$termId} from index: " . $e->getMessage());
        }
    }
}

