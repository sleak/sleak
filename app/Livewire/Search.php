<?php

namespace App\Livewire;

use Livewire\Attributes\Url;
use Livewire\Component;
use WP_Query;
use WP_Post;

use function App\getImageElement;

class Search extends Component
{
    /**
     * The search query.
     */
    #[Url]
    public string $query = '';

    /**
     * Search results.
     */
    public $results;

    /**
     * Mount the component.
     */
    public function mount()
    {
        $this->results = collect();
        
        // Perform search if query exists on mount
        if (!empty($this->query)) {
            $this->performSearch();
        }
    }

    /**
     * Handle form submission - redirect to WordPress search page.
     */
    public function search()
    {
        if (empty($this->query)) {
            return;
        }

        return redirect(home_url('/?s=' . urlencode($this->query)));
    }

    /**
     * Updated query - perform search when query changes.
     * 
     * @return void
     */
    public function updatedQuery()
    {
        $this->performSearch();
    }

    /**
     * Perform the search.
     * 
     * @return void
     */
    public function performSearch()
    {
        if (empty($this->query)) {
            $this->results = collect();
            
            return;
        }

        $args = [
            's' => $this->query,
            'post_type' => 'any',
            'post_status' => 'publish',
            'posts_per_page' => 5,
            'orderby' => 'relevance',
        ];

        $query = new WP_Query($args);
        $results = [];

        if ($query->have_posts()) {
            foreach ($query->get_posts() as $post) {
                $results[] = $this->formatResult($post);
            }
        }

        wp_reset_postdata();

        $this->results = collect($results);
    }

    /**
     * Format a WP_Post into a result array.
     *
     * @param WP_Post $post
     * @return array
     */
    protected function formatResult(WP_Post $post): array
    {
        $thumbnailId = get_post_thumbnail_id($post->ID);
        $imageElement = $thumbnailId 
            ? getImageElement($thumbnailId, 'medium', 'w-full h-full aspect-1/1 object-cover')
            : null;

        $excerpt = $post->post_excerpt;
        
        if (empty($excerpt)) {
            $excerpt = wp_trim_words(strip_shortcodes($post->post_content), 20);
        }

        return [
            'id' => $post->ID,
            'url' => get_permalink($post->ID),
            'title' => get_the_title($post->ID),
            'excerpt' => $excerpt,
            'image' => $imageElement,
        ];
    }

    /**
     * Render the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.search');
    }
}