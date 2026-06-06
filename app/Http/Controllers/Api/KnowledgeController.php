<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DocumentIngestionService;
use App\Services\OpenAiService;
use App\Services\SupabaseVectorStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KnowledgeController extends Controller
{
    public function ingest(Request $request, DocumentIngestionService $ingestion): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
            'metadata' => ['nullable', 'array'],
        ]);

        $result = $ingestion->ingestText($data['title'], $data['content'], $data['metadata'] ?? []);

        return response()->json($result, 201);
    }

    public function ask(
        Request $request,
        OpenAiService $openAi,
        SupabaseVectorStore $vectorStore,
    ): JsonResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:4000'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:12'],
            'threshold' => ['nullable', 'numeric', 'min:0', 'max:1'],
        ]);

        $embedding = $openAi->createSmallEmbedding($data['question']);
        $matches = $vectorStore->matchDocuments(
            $embedding,
            (int) ($data['limit'] ?? 6),
            (float) ($data['threshold'] ?? 0.5),
        );
        $answer = $openAi->answerWithContext($data['question'], $matches);

        return response()->json([
            'answer' => $answer,
            'matches' => $matches,
            'models' => [
                'question_embedding' => config('ai.openai.embedding_small_model'),
                'response' => config('ai.openai.response_model'),
            ],
        ]);
    }
}
