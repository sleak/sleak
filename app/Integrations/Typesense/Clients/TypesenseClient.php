<?php

namespace App\Integrations\Typesense\Clients;

use Illuminate\Support\Facades\Log;
use Typesense\Client as OfficialClient;
use Typesense\Exceptions\ObjectAlreadyExists;
use Typesense\Exceptions\ObjectNotFound;
use Typesense\Exceptions\TypesenseClientError;

class TypesenseClient
{
    protected OfficialClient $client;

    /**
     * @param array $config Configuration array (from config file)
     */
    public function __construct(array $config = [])
    {
        if (empty($config)) {
            $config = config('typesense', []);
        }

        $this->client = new OfficialClient([
            'api_key' => (string) ($config['api_key'] ?? ''),
            'nodes' => [[
                'host' => $config['host'] ?? 'localhost',
                'port' => (string) ($config['port'] ?? '8108'),
                'protocol' => $config['protocol'] ?? 'http',
            ]],
            'connection_timeout_seconds' => $config['connection_timeout_seconds']
                ?? $config['search_timeout']
                ?? 2,
        ]);
    }

    /**
     * @return OfficialClient
     */
    public function raw(): OfficialClient
    {
        return $this->client;
    }

    /**
     * @param string $collectionName
     * @param array $schema
     * @return array|null
     */
    public function createCollection(string $collectionName, array $schema): ?array
    {
        try {
            return $this->client->collections->create($schema);
        } catch (ObjectAlreadyExists $e) {
            Log::info("Typesense: Collection {$collectionName} already exists, skipping creation.");
            return ['message' => 'Collection already exists'];
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to create collection {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @return array|null
     */
    public function listCollections(): ?array
    {
        try {
            return $this->client->collections->retrieve();
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to list collections: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @param string $collectionName
     * @return array|null
     */
    public function getCollection(string $collectionName): ?array
    {
        try {
            return $this->client->collections[$collectionName]->retrieve();
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to get collection {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @param string $collectionName
     * @return array|null
     */
    public function deleteCollection(string $collectionName): ?array
    {
        try {
            return $this->client->collections[$collectionName]->delete();
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to delete collection {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Index (upsert) a single document.
     *
     * @param string $collectionName
     * @param array $document
     * @return array|null
     */
    public function indexDocument(string $collectionName, array $document): ?array
    {
        try {
            return $this->client->collections[$collectionName]->documents->upsert($document);
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to index document in {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Batch import documents using upsert action.
     *
     * @param string $collectionName
     * @param array $documents
     * @return array|null
     */
    public function batchIndexDocuments(string $collectionName, array $documents): ?array
    {
        try {
            $results = $this->client->collections[$collectionName]->documents->import($documents, ['action' => 'upsert']);

            $successCount = 0;
            $errorCount = 0;

            foreach ($results as $result) {
                if ($result['success'] ?? false) {
                    $successCount++;
                } else {
                    $errorCount++;
                    if ($errorCount <= 5) {
                        Log::warning('Typesense: Document import error', $result);
                    }
                }
            }

            return [
                'success' => true,
                'imported' => $successCount,
                'errors' => $errorCount,
                'total' => count($documents),
            ];
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to batch index documents in {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @param string $collectionName
     * @param string $documentId
     * @return array|null
     */
    public function getDocument(string $collectionName, string $documentId): ?array
    {
        try {
            return $this->client->collections[$collectionName]->documents[$documentId]->retrieve();
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to get document {$documentId} from {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @param string $collectionName
     * @param array $queryParams
     * @return array|null
     */
    public function listDocuments(string $collectionName, array $queryParams = []): ?array
    {
        try {
            return $this->client->collections[$collectionName]->documents->search($queryParams);
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to list documents from {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @param string $collectionName
     * @param array $queryParams
     * @return array|null
     */
    public function searchDocuments(string $collectionName, array $queryParams): ?array
    {
        try {
            return $this->client->collections[$collectionName]->documents->search($queryParams);
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to search documents in {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @param string $collectionName
     * @param string $documentId
     * @return array|null
     */
    public function deleteDocument(string $collectionName, string $documentId): ?array
    {
        try {
            return $this->client->collections[$collectionName]->documents[$documentId]->delete();
        } catch (ObjectNotFound $e) {
            Log::info("Typesense: Document {$documentId} not found in {$collectionName}, skipping delete.");
            return null;
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to delete document {$documentId} from {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * @param string $collectionName
     * @param string $documentId
     * @param array $document
     * @return array|null
     */
    public function updateDocument(string $collectionName, string $documentId, array $document): ?array
    {
        try {
            return $this->client->collections[$collectionName]->documents[$documentId]->update($document);
        } catch (TypesenseClientError $e) {
            Log::error("Typesense: Failed to update document {$documentId} in {$collectionName}: {$e->getMessage()}");
            return null;
        }
    }
}
