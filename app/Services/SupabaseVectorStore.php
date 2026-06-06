<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class SupabaseVectorStore
{
    public function insertDocumentChunk(
        string $title,
        string $content,
        int $chunkIndex,
        array $embedding,
        array $metadata = [],
    ): array {
        $payload = [
            'title' => $title,
            'content' => $content,
            'chunk_index' => $chunkIndex,
            'metadata' => $metadata,
            'embedding' => $this->vectorToString($embedding),
        ];

        return $this->client()
            ->withHeader('Prefer', 'return=representation')
            ->post('/rest/v1/'.config('ai.supabase.documents_table'), $payload)
            ->throw()
            ->json();
    }

    public function matchDocuments(array $searchEmbedding, int $limit = 6, float $threshold = 0.7): array
    {
        $payload = [
            'query_embedding' => $this->vectorToString($searchEmbedding),
            'match_count' => $limit,
            'match_threshold' => $threshold,
        ];

        $result = $this->client()
            ->post('/rest/v1/rpc/'.config('ai.supabase.match_function'), $payload)
            ->throw()
            ->json();

        return is_array($result) ? $result : [];
    }

    public function healthCheck(): array
    {
        $url = trim((string) config('ai.supabase.url'));
        $key = trim((string) config('ai.supabase.service_role_key'));

        if (! $url || ! $key) {
            return [
                'ok' => false,
                'message' => 'Faltan SUPABASE_URL o SUPABASE_SERVICE_ROLE_KEY.',
            ];
        }

        if (! str_starts_with($url, 'https://')) {
            return [
                'ok' => false,
                'message' => 'SUPABASE_URL debe iniciar con https://, por ejemplo https://tu-proyecto.supabase.co.',
            ];
        }

        try {
            $this->client(10)
                ->get('/rest/v1/'.config('ai.supabase.documents_table'), [
                    'select' => 'id',
                    'limit' => 1,
                ])
                ->throw();

            return [
                'ok' => true,
                'message' => 'Conectado a Supabase y tabla disponible.',
            ];
        } catch (Throwable $exception) {
            return [
                'ok' => false,
                'message' => $exception->getMessage(),
            ];
        }
    }

    private function client(int $timeout = 90): PendingRequest
    {
        $url = trim((string) config('ai.supabase.url'));
        $key = trim((string) config('ai.supabase.service_role_key'));

        if (! $url || ! $key) {
            throw new RuntimeException('SUPABASE_URL and SUPABASE_SERVICE_ROLE_KEY must be configured.');
        }

        if (! str_starts_with($url, 'https://')) {
            throw new RuntimeException('SUPABASE_URL must start with https://.');
        }

        return Http::baseUrl(rtrim($url, '/'))
            ->withHeaders([
                'apikey' => $key,
                'Authorization' => 'Bearer '.$key,
            ])
            ->acceptJson()
            ->asJson()
            ->withOptions([
                'verify' => $this->sslVerifyOption(),
            ])
            ->timeout($timeout);
    }

    private function sslVerifyOption(): bool|string
    {
        $caBundle = trim((string) config('ai.supabase.ca_bundle'));

        if ($caBundle !== '') {
            if (! is_file($caBundle)) {
                throw new RuntimeException("SUPABASE_CA_BUNDLE does not exist: {$caBundle}");
            }

            return $caBundle;
        }

        return filter_var(config('ai.supabase.ssl_verify'), FILTER_VALIDATE_BOOLEAN);
    }

    private function vectorToString(array $embedding): string
    {
        return '['.implode(',', $embedding).']';
    }
}
