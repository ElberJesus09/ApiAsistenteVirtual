<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiService
{
    public function createLargeEmbedding(string $text): array
    {
        return $this->createEmbedding($text, config('ai.openai.embedding_large_model'));
    }

    public function createSmallEmbedding(string $text): array
    {
        return $this->createEmbedding($text, config('ai.openai.embedding_small_model'));
    }

    public function createEmbedding(string $text, string $model): array
    {
        $response = $this->client()
            ->post('/embeddings', [
                'model' => $model,
                'input' => $text,
                'encoding_format' => 'float',
            ])
            ->throw()
            ->json();

        $embedding = Arr::get($response, 'data.0.embedding');

        if (! is_array($embedding)) {
            throw new RuntimeException('OpenAI did not return an embedding vector.');
        }

        return $embedding;
    }

    public function answerWithContext(string $question, array $contexts): string
    {
        $contextText = collect($contexts)
            ->map(fn (array $item, int $index) => 'Documento '.($index + 1).":\n".($item['content'] ?? ''))
            ->implode("\n\n---\n\n");

        $response = $this->client()
            ->post('/responses', [
                'model' => config('ai.openai.response_model'),
                'input' => [
                    [
                        'role' => 'system',
                        'content' => [
                            [
                                'type' => 'input_text',
                                'text' => 'Responde en espanol usando solo el contexto entregado. Si no hay informacion suficiente, dilo claramente.',
                            ],
                        ],
                    ],
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'input_text',
                                'text' => "Contexto:\n{$contextText}\n\nPregunta:\n{$question}",
                            ],
                        ],
                    ],
                ],
            ])
            ->throw()
            ->json();

        return $response['output_text']
            ?? $this->extractOutputText($response)
            ?? 'No se pudo generar una respuesta.';
    }

    private function client(): PendingRequest
    {
        $apiKey = config('ai.openai.api_key');

        if (! $apiKey) {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        return Http::baseUrl(rtrim(config('ai.openai.base_url'), '/'))
            ->withToken($apiKey)
            ->acceptJson()
            ->asJson()
            ->timeout(90);
    }

    private function extractOutputText(array $response): ?string
    {
        $parts = [];

        foreach ($response['output'] ?? [] as $output) {
            foreach ($output['content'] ?? [] as $content) {
                if (($content['type'] ?? null) === 'output_text' && isset($content['text'])) {
                    $parts[] = $content['text'];
                }
            }
        }

        return $parts === [] ? null : trim(implode("\n", $parts));
    }
}
