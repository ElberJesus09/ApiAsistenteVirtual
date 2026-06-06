<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeDocument;
use App\Services\SupabaseVectorStore;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        Gate::authorize('viewPanel', KnowledgeDocument::class);

        return view('dashboard', $this->data());
    }

    public function data(): array
    {
        $supabaseHealth = app(SupabaseVectorStore::class)->healthCheck();

        return [
            'configured' => [
                'openai' => filled(config('ai.openai.api_key')),
                'supabase' => filled(config('ai.supabase.url')) && filled(config('ai.supabase.service_role_key')),
                'apiToken' => filled(config('ai.api_token')),
            ],
            'models' => [
                'large' => config('ai.openai.embedding_large_model'),
                'small' => config('ai.openai.embedding_small_model'),
                'response' => config('ai.openai.response_model'),
            ],
            'supabaseHealth' => $supabaseHealth,
            'supabaseSql' => $this->supabaseSql(),
        ];
    }

    private function supabaseSql(): string
    {
        return <<<'SQL'
create extension if not exists vector;

create table if not exists document_chunks (
  id bigserial primary key,
  title text not null,
  content text not null,
  chunk_index integer not null default 0,
  metadata jsonb not null default '{}'::jsonb,
  embedding vector(1536) not null,
  created_at timestamptz not null default now()
);

create index if not exists document_chunks_embedding_idx
on document_chunks using ivfflat (embedding vector_cosine_ops)
with (lists = 100);

create or replace function match_documents(
  query_embedding vector(1536),
  match_threshold float,
  match_count int
)
returns table (
  id bigint,
  title text,
  content text,
  metadata jsonb,
  similarity float
)
language sql stable
as $$
  select
    document_chunks.id,
    document_chunks.title,
    document_chunks.content,
    document_chunks.metadata,
    1 - (document_chunks.embedding <=> query_embedding) as similarity
  from document_chunks
  where 1 - (document_chunks.embedding <=> query_embedding) > match_threshold
  order by document_chunks.embedding <=> query_embedding
  limit match_count;
$$;

-- If your table was created with the old large column and you now want small-only:
alter table document_chunks drop column if exists embedding_large;
SQL;
    }
}
