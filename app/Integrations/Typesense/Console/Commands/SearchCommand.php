<?php

namespace App\Integrations\Typesense\Console\Commands;

use App\Integrations\PolylangPro\Polylang;
use App\Integrations\Typesense\Clients\TypesenseClient;
use App\Integrations\Typesense\Services\TypesenseIndexer;
use Illuminate\Console\Command;

class SearchCommand extends Command
{
    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'typesense:search 
                            {query : Search query}
                            {--collection= : Collection to search (default: auto-detect from language)}
                            {--language= : Language code (sv or en, default: current language)}
                            {--per-page=10 : Number of results per page}
                            {--page=1 : Page number}
                            {--post-type= : Filter by post type}
                            {--category= : Filter by category slug}
                            {--tag= : Filter by tag slug}
                            {--raw : Show raw JSON response}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Search documents in Typesense';

    protected TypesenseClient $client;
    protected TypesenseIndexer $indexer;

    public function __construct(TypesenseClient $client, TypesenseIndexer $indexer)
    {
        parent::__construct();
        $this->client = $client;
        $this->indexer = $indexer;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $query = $this->argument('query');
        $collection = $this->option('collection');
        $language = $this->option('language');
        $perPage = (int) $this->option('per-page');
        $page = (int) $this->option('page');
        $postType = $this->option('post-type');
        $category = $this->option('category');
        $tag = $this->option('tag');
        $raw = $this->option('raw');

        // Determine collection name
        if (!$collection) {
            if (!$language) {
                $language = $this->getCurrentLanguage();
            }
            $collection = $this->indexer->getCollectionName($language);
        }

        // Build search parameters
        $searchParams = [
            'q' => $query,
            'query_by' => 'title,content,excerpt',
            'per_page' => $perPage,
            'page' => $page,
            'sort_by' => '_text_match:desc,date:desc',
        ];

        // Build filters
        $filters = [];

        if ($postType) {
            $filters[] = "post_type:={$postType}";
        }

        if ($category) {
            $filters[] = "categories:={$category}";
        }

        if ($tag) {
            $filters[] = "tags:={$tag}";
        }

        if (!empty($filters)) {
            $searchParams['filter_by'] = implode(' && ', $filters);
        }

        $this->info("Searching collection: {$collection}");
        $this->line("Query: {$query}");
        if (!empty($filters)) {
            $this->line("Filters: " . implode(' && ', $filters));
        }
        $this->newLine();

        $results = $this->client->searchDocuments($collection, $searchParams);

        if ($results === null) {
            $this->error('Failed to search Typesense.');
            return 1;
        }

        if ($raw) {
            $this->line(json_encode($results, JSON_PRETTY_PRINT));
            return 0;
        }

        // Display formatted results
        $found = $results['found'] ?? 0;
        $hits = $results['hits'] ?? [];
        $currentPage = $results['page'] ?? $page;
        $searchTime = $results['search_time_ms'] ?? 0;

        $this->info("Found {$found} result(s) in {$searchTime}ms");
        $this->line("Page {$currentPage}");
        $this->newLine();

        if (empty($hits)) {
            $this->warn('No results found.');
            return 0;
        }

        $headers = ['ID', 'Title', 'Type', 'URL'];
        $rows = [];

        foreach ($hits as $hit) {
            $document = $hit['document'] ?? [];
            $highlights = $hit['highlights'] ?? [];

            $title = $document['title'] ?? 'N/A';
            if (!empty($highlights)) {
                $titleHighlight = $highlights[0]['snippets'][0] ?? null;
                if ($titleHighlight) {
                    $title = $titleHighlight;
                }
            }

            $rows[] = [
                $document['id'] ?? 'N/A',
                $this->truncate($title, 50),
                $document['post_type'] ?? 'N/A',
                $this->truncate($document['url'] ?? 'N/A', 40),
            ];
        }

        $this->table($headers, $rows);

        $this->newLine();
        $this->info("Showing " . count($hits) . " of {$found} result(s)");

        return 0;
    }

    /**
     * Get current language
     *
     * @return string
     */
    protected function getCurrentLanguage(): string
    {
        if (!Polylang::isActive()) {
            return 'sv';
        }

        $language = Polylang::currentLanguage();

        if ($language === 'en' || $language === 'en_US') {
            return 'en';
        }

        return 'sv';
    }

    /**
     * Truncate string
     *
     * @param string $string
     * @param int $length
     * @return string
     */
    protected function truncate(string $string, int $length): string
    {
        if (mb_strlen($string) <= $length) {
            return $string;
        }

        return mb_substr($string, 0, $length - 3) . '...';
    }
}

