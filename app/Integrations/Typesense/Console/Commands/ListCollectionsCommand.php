<?php

namespace App\Integrations\Typesense\Console\Commands;

use App\Integrations\Typesense\Clients\TypesenseClient;
use Illuminate\Console\Command;

class ListCollectionsCommand extends Command
{
    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'typesense:list-collections 
                            {--collection= : Show details for a specific collection}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all Typesense collections (indexes)';

    protected TypesenseClient $client;

    public function __construct(TypesenseClient $client)
    {
        parent::__construct();
        $this->client = $client;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $collectionName = $this->option('collection');

        if ($collectionName) {
            return $this->showCollectionDetails($collectionName);
        }

        return $this->listAllCollections();
    }

    /**
     * List all collections
     *
     * @return int
     */
    protected function listAllCollections(): int
    {
        $this->info('Fetching collections from Typesense...');
        $this->newLine();

        $collections = $this->client->listCollections();

        if ($collections === null) {
            $this->error('Failed to fetch collections from Typesense.');
            return 1;
        }

        // Handle different response formats
        // Typesense API might return collections directly as array or wrapped in 'collections' key
        if (isset($collections['collections']) && is_array($collections['collections'])) {
            $collectionsList = $collections['collections'];
        } elseif (is_array($collections) && isset($collections[0]) && is_array($collections[0])) {
            // Response is directly an array of collections
            $collectionsList = $collections;
        } else {
            // Try to find collections in response
            $collectionsList = [];
            foreach ($collections as $key => $value) {
                if (is_array($value) && isset($value['name'])) {
                    $collectionsList[] = $value;
                } elseif ($key === 'collections' && is_array($value)) {
                    $collectionsList = $value;
                    break;
                }
            }
        }

        if (empty($collectionsList)) {
            $this->warn('No collections found.');
            return 0;
        }

        $this->info('Collections:');
        $this->newLine();

        $headers = ['Name', 'Documents', 'Fields'];
        $rows = [];

        foreach ($collectionsList as $collection) {
            $rows[] = [
                $collection['name'] ?? 'N/A',
                $collection['num_documents'] ?? 0,
                count($collection['fields'] ?? []),
            ];
        }

        $this->table($headers, $rows);

        $this->newLine();
        $this->info('Use --collection=<name> to see detailed information about a specific collection.');

        return 0;
    }

    /**
     * Show details for a specific collection
     *
     * @param string $collectionName
     * @return int
     */
    protected function showCollectionDetails(string $collectionName): int
    {
        $this->info("Fetching details for collection: {$collectionName}");
        $this->newLine();

        $collection = $this->client->getCollection($collectionName);

        if ($collection === null) {
            $this->error("Failed to fetch collection '{$collectionName}' from Typesense.");
            return 1;
        }

        $this->info('Collection Details:');
        $this->newLine();

        $this->line("Name: {$collection['name']}");
        $this->line("Documents: " . ($collection['num_documents'] ?? 0));
        $this->line("Default Sorting Field: " . ($collection['default_sorting_field'] ?? 'N/A'));
        $this->newLine();

        $fields = $collection['fields'] ?? [];
        if (!empty($fields)) {
            $this->info('Fields:');
            $this->newLine();

            $headers = ['Name', 'Type', 'Facet', 'Optional', 'Index'];
            $rows = [];

            foreach ($fields as $field) {
                $rows[] = [
                    $field['name'] ?? 'N/A',
                    $field['type'] ?? 'N/A',
                    isset($field['facet']) && $field['facet'] ? 'Yes' : 'No',
                    isset($field['optional']) && $field['optional'] ? 'Yes' : 'No',
                    isset($field['index']) && $field['index'] ? 'Yes' : 'No',
                ];
            }

            $this->table($headers, $rows);
        }

        return 0;
    }
}

