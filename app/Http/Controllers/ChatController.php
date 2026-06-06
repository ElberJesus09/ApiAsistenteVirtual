<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeDocument;
use App\Services\OpenAiService;
use App\Services\SupabaseVectorStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class ChatController extends Controller
{
    public function ask(
        Request $request,
        OpenAiService $openAi,
        SupabaseVectorStore $vectorStore,
    ): View
    {
        Gate::authorize('ask', KnowledgeDocument::class);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:4000'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:12'],
            'threshold' => ['nullable', 'numeric', 'min:0', 'max:1'],
        ]);

        try {
            $embedding = $openAi->createSmallEmbedding($data['question']);
            $matches = $vectorStore->matchDocuments(
                $embedding,
                (int) ($data['limit'] ?? 6),
                (float) ($data['threshold'] ?? 0.5),
            );

            $answer = $openAi->answerWithContext($data['question'], $matches);

            return view('dashboard', [
                ...app(DashboardController::class)->data(),
                'question' => $data['question'],
                'answer' => $answer,
                'matches' => $matches,
            ]);
        } catch (Throwable $exception) {
            return back()->withErrors(['question' => $exception->getMessage()])->withInput();
        }
    }
}
