<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeDocument;
use App\Services\DocumentIngestionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Throwable;

class DocumentController extends Controller
{
    public function store(Request $request, DocumentIngestionService $ingestion): RedirectResponse
    {
        Gate::authorize('ingest', KnowledgeDocument::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['nullable', 'string'],
            'document' => ['nullable', 'file', 'max:20480'],
        ]);

        if (blank($data['content'] ?? null) && ! $request->hasFile('document')) {
            return back()->withErrors(['content' => 'Agrega texto o sube un archivo.'])->withInput();
        }

        try {
            $text = $request->hasFile('document')
                ? $ingestion->textFromUpload($request->file('document'))
                : (string) $data['content'];

            $result = $ingestion->ingestText($data['title'], $text, [
                'source' => $request->hasFile('document') ? $request->file('document')->getClientOriginalName() : 'panel',
            ]);

            return back()->with('status', "Documento guardado en Supabase: {$result['chunks']} fragmento(s).");
        } catch (Throwable $exception) {
            return back()->withErrors(['document' => $exception->getMessage()])->withInput();
        }
    }
}
