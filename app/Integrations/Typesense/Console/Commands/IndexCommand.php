<?php

namespace App\Integrations\Typesense\Console\Commands;

use App\Integrations\Typesense\Services\TypesenseIndexer;
use Illuminate\Console\Command;

class IndexCommand extends Command
{
    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'typesense:index 
                            {--clear : Clear existing indexes before indexing}
                            {--post-type= : Index specific post type only}
                            {--show-errors : Show detailed error messages for failed documents}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Index all posts and categories in Typesense';

    protected TypesenseIndexer $indexer;

    public function __construct(TypesenseIndexer $indexer)
    {
        parent::__construct();
        $this->indexer = $indexer;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $clearFirst = $this->option('clear');
        $postType = $this->option('post-type');
        $showErrors = $this->option('show-errors');

        if ($clearFirst) {
            $this->info('Clearing existing indexes...');
        }

        if ($postType) {
            $this->info("Indexing posts of type: {$postType}");
        } else {
            $this->info('Indexing all posts...');
        }

        $startTime = microtime(true);

        $stats = $this->indexer->indexAllPosts($clearFirst, $postType, $showErrors);

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        // Display results
        $this->newLine();
        $this->info('Indexing completed!');
        $this->newLine();

        foreach ($stats as $language => $stat) {
            $this->line("Language: {$language}");
            $this->line("  Indexed: {$stat['indexed']}");
            if ($stat['errors'] > 0) {
                $this->error("  Errors: {$stat['errors']}");
                if (!empty($stat['error_details'])) {
                    $this->newLine();
                    $this->warn('  Error details:');

                    foreach ($stat['error_details'] as $detail) {
                        $this->line("    {$detail}");
                    }
                    
                    $this->newLine();
                }
            }
            $this->newLine();
        }

        $this->line("Time taken: {$duration} seconds");

        return 0;
    }
}

