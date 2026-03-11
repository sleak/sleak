<?php

namespace App\Integrations\Typesense\Clients;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;

class TypesenseClient
{
    protected Client $client;
    protected string $baseUrl;
    protected string $apiKey;
    protected int $timeout;

    /**
     * Initialize the Typesense client
     *
     * @param array $config Configuration array (from config file)
     */
    public function __construct(array $config = [])
    {
        // Load config from config file if not provided
        if (empty($config)) {
            $config = config('typesense', []);
        }

        $host = $config['host'] ?? 'localhost';
        $port = $config['port'] ?? 8108;
        $protocol = $config['protocol'] ?? 'http';
        $this->apiKey = $config['api_key'] ?? 'xyz';
        $this->timeout = $config['timeout'] ?? 30;

        $this->baseUrl = rtrim("{$protocol}://{$host}:{$port}", '/');

        $this->client = new Client([
            'base_uri' => $this->baseUrl . '/',
            'timeout' => $this->timeout,
            'headers' => [
                'X-TYPESENSE-API-KEY' => $this->apiKey,
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Create a collection
     *
     * @param string $collectionName
     * @param array $schema
     * @return array|null
     */
    public function createCollection(string $collectionName, array $schema): ?array
    {
        try {
            $response = $this->client->post("collections", [
                'json' => $schema,
            ]);

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            // Handle 409 Conflict - collection already exists (this is fine)
            if ($e instanceof ClientException && $e->hasResponse()) {
                $statusCode = $e->getResponse()->getStatusCode();
                if ($statusCode === 409) {
                    Log::info("Typesense: Collection {$collectionName} already exists, skipping creation.");
                    return ['message' => 'Collection already exists'];
                }
            }
            
            Log::error("Typesense: Failed to create collection {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * List all collections
     *
     * @return array|null
     */
    public function listCollections(): ?array
    {
        try {
            $response = $this->client->get("collections");

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to list collections: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get a specific collection
     *
     * @param string $collectionName
     * @return array|null
     */
    public function getCollection(string $collectionName): ?array
    {
        try {
            $response = $this->client->get("collections/{$collectionName}");

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to get collection {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete a collection
     *
     * @param string $collectionName
     * @return array|null
     */
    public function deleteCollection(string $collectionName): ?array
    {
        try {
            $response = $this->client->delete("collections/{$collectionName}");

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to delete collection {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Index a single document
     *
     * @param string $collectionName
     * @param array $document
     * @return array|null
     */
    public function indexDocument(string $collectionName, array $document): ?array
    {
        try {
            $response = $this->client->post("collections/{$collectionName}/documents", [
                'json' => $document,
            ]);

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to index document in {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Batch index documents
     *
     * @param string $collectionName
     * @param array $documents
     * @param bool $includeErrorDetails Return error lines in result for debugging
     * @return array|null
     */
    public function batchIndexDocuments(string $collectionName, array $documents, bool $includeErrorDetails = false): ?array
    {
        try {
            // Typesense import endpoint expects newline-delimited JSON (NDJSON)
            $ndjson = '';
            foreach ($documents as $document) {
                $ndjson .= json_encode($document) . "\n";
            }

            $response = $this->client->post("collections/{$collectionName}/documents/import", [
                'body' => $ndjson,
                'headers' => [
                    'Content-Type' => 'text/plain',
                ],
                'query' => [
                    'action' => 'create',
                ],
            ]);

            $statusCode = $response->getStatusCode();
            
            if ($statusCode >= 200 && $statusCode < 300) {
                // Import endpoint returns text/plain, not JSON
                // Each line indicates success/failure for each document
                $body = $response->getBody()->getContents();
                
                // Count successful imports (lines containing "Success" or status 201)
                $lines = explode("\n", trim($body));
                $successCount = 0;
                $errorCount = 0;
                
                $errorLines = [];

                foreach ($lines as $line) {
                    if (empty(trim($line))) {
                        continue;
                    }
                    
                    // Check if line indicates success
                    $lineData = json_decode($line, true);
                    if ($lineData && isset($lineData['success']) && $lineData['success']) {
                        $successCount++;
                    } elseif ($lineData && isset($lineData['code']) && $lineData['code'] == 201) {
                        $successCount++;
                    } else {
                        $errorCount++;
                        $errorLines[] = $line;

                        if (!$includeErrorDetails && $errorCount <= 5) { // Log first 5 errors
                            Log::warning("Typesense: Document import error: {$line}");
                        }
                    }
                }
                
                $result = [
                    'success' => true,
                    'imported' => $successCount,
                    'errors' => $errorCount,
                    'total' => count($documents),
                ];

                if ($includeErrorDetails && !empty($errorLines)) {
                    $result['error_details'] = $errorLines;
                }

                return $result;
            }

            Log::error("Typesense: Batch import returned HTTP status {$statusCode}");
            return null;
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to batch index documents in {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Retrieve a document by ID
     *
     * @param string $collectionName
     * @param string $documentId
     * @return array|null
     */
    public function getDocument(string $collectionName, string $documentId): ?array
    {
        try {
            $response = $this->client->get("collections/{$collectionName}/documents/{$documentId}");

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to get document {$documentId} from {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * List documents in a collection (with optional filters)
     *
     * @param string $collectionName
     * @param array $queryParams Optional query parameters (q, filter_by, per_page, page, etc.)
     * @return array|null
     */
    public function listDocuments(string $collectionName, array $queryParams = []): ?array
    {
        try {
            $response = $this->client->get("collections/{$collectionName}/documents", [
                'query' => $queryParams,
            ]);

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to list documents from {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Search documents
     *
     * @param string $collectionName
     * @param array $queryParams
     * @return array|null
     */
    public function searchDocuments(string $collectionName, array $queryParams): ?array
    {
        try {
            $response = $this->client->get("collections/{$collectionName}/documents/search", [
                'query' => $queryParams,
            ]);

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to search documents in {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete a document
     *
     * @param string $collectionName
     * @param int $documentId
     * @return array|null
     */
    public function deleteDocument(string $collectionName, int $documentId): ?array
    {
        try {
            $response = $this->client->delete("collections/{$collectionName}/documents/{$documentId}");

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to delete document {$documentId} from {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update a document
     *
     * @param string $collectionName
     * @param string $documentId Document ID as string
     * @param array $document
     * @return array|null
     */
    public function updateDocument(string $collectionName, string $documentId, array $document): ?array
    {
        try {
            $response = $this->client->patch("collections/{$collectionName}/documents/{$documentId}", [
                'json' => $document,
            ]);

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            Log::error("Typesense: Failed to update document {$documentId} in {$collectionName}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Parse HTTP response
     *
     * @param \Psr\Http\Message\ResponseInterface $response
     * @return array|null
     */
    protected function parseResponse($response): ?array
    {
        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();

        if ($statusCode < 200 || $statusCode >= 300) {
            Log::error("Typesense: API returned HTTP status {$statusCode} - {$body}");
            return null;
        }

        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error("Typesense: Failed to decode JSON response: " . json_last_error_msg());
            return null;
        }

        return $data;
    }
}

