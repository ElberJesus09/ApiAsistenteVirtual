<x-layouts.app title="Panel API RAG">
    <header class="border-b border-zinc-800 bg-zinc-950/90">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded bg-cyan-300 font-semibold text-zinc-950">AI</div>
                <div>
                    <h1 class="text-base font-semibold text-white">Panel API RAG</h1>
                    <p class="text-xs text-zinc-500">Supabase vector store + OpenAI</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded border border-zinc-700 px-3 py-2 text-sm text-zinc-200 transition hover:border-zinc-500 hover:text-white">Salir</button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8">
        @if (session('status'))
            <div class="mb-6 rounded border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm text-emerald-100">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-100">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="grid gap-4 md:grid-cols-3">
            @foreach ([['OpenAI', $configured['openai'], $models['response'], null], ['Supabase', $configured['supabase'] && $supabaseHealth['ok'], config('ai.supabase.documents_table'), $supabaseHealth['message']], ['API Token', $configured['apiToken'], 'Bearer / X-API-Token', null]] as [$label, $ready, $detail, $message])
                <div class="rounded border border-zinc-800 bg-zinc-900 p-4">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-sm font-medium text-zinc-200">{{ $label }}</p>
                        <span class="rounded px-2 py-1 text-xs font-medium {{ $ready ? 'bg-emerald-400/15 text-emerald-200' : 'bg-amber-400/15 text-amber-200' }}">
                            {{ $ready ? ($label === 'Supabase' ? 'Conectado' : 'Listo') : 'Pendiente' }}
                        </span>
                    </div>
                    <p class="mt-3 truncate text-sm text-zinc-500">{{ $detail }}</p>
                    @if ($message)
                        <p class="mt-2 line-clamp-2 text-xs {{ $ready ? 'text-emerald-200/80' : 'text-amber-200/80' }}">{{ $message }}</p>
                    @endif
                </div>
            @endforeach
        </section>

        <section class="mt-8 grid gap-8 lg:grid-cols-[1fr_0.9fr]">
            <div class="space-y-8">
                <div>
                    <div class="mb-4 flex items-end justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-semibold text-white">Subir documentos iniciales</h2>
                            <p class="mt-1 text-sm text-zinc-400">La ingesta guarda solo {{ $models['small'] }} por fragmento en Supabase.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="rounded border border-zinc-800 bg-zinc-900 p-5">
                        @csrf
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="title" class="block text-sm font-medium text-zinc-200">Titulo</label>
                                <input id="title" name="title" value="{{ old('title') }}" required class="mt-2 w-full rounded border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none focus:border-cyan-300">
                            </div>
                            <div>
                                <label for="document" class="block text-sm font-medium text-zinc-200">Archivo</label>
                                <input id="document" name="document" type="file" accept=".pdf,.txt,.md,.csv,.json,.log" class="mt-2 w-full rounded border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-zinc-300 file:mr-4 file:rounded file:border-0 file:bg-zinc-800 file:px-3 file:py-2 file:text-sm file:text-zinc-100">
                                <p class="mt-2 text-xs text-zinc-500">PDF con texto seleccionable, txt, md, csv, json o log.</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <label for="content" class="block text-sm font-medium text-zinc-200">Contenido manual</label>
                            <textarea id="content" name="content" rows="8" class="mt-2 w-full resize-y rounded border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm leading-6 text-white outline-none focus:border-cyan-300">{{ old('content') }}</textarea>
                        </div>

                        <div class="mt-5 flex justify-end">
                            <button class="rounded bg-cyan-300 px-4 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-cyan-200">Crear embeddings y guardar</button>
                        </div>
                    </form>
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-white">Probar pregunta</h2>
                    <p class="mt-1 text-sm text-zinc-400">La pregunta usa {{ $models['small'] }} para buscar contexto y {{ $models['response'] }} para responder.</p>

                    <form method="POST" action="{{ route('chat.ask') }}" class="mt-4 rounded border border-zinc-800 bg-zinc-900 p-5">
                        @csrf
                        <label for="question" class="block text-sm font-medium text-zinc-200">Pregunta</label>
                        <textarea id="question" name="question" rows="4" required class="mt-2 w-full resize-y rounded border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm leading-6 text-white outline-none focus:border-cyan-300">{{ old('question', $question ?? '') }}</textarea>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="limit" class="block text-sm font-medium text-zinc-200">Resultados</label>
                                <input id="limit" name="limit" type="number" min="1" max="12" value="6" class="mt-2 w-full rounded border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none focus:border-cyan-300">
                            </div>
                            <div>
                                <label for="threshold" class="block text-sm font-medium text-zinc-200">Similitud minima</label>
                                <input id="threshold" name="threshold" type="number" min="0" max="1" step="0.01" value="0.50" class="mt-2 w-full rounded border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none focus:border-cyan-300">
                            </div>
                        </div>

                        <div class="mt-5 flex justify-end">
                            <button class="rounded bg-white px-4 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-zinc-200">Consultar</button>
                        </div>
                    </form>

                    @isset($answer)
                        <div class="mt-4 rounded border border-cyan-400/40 bg-cyan-400/10 p-5">
                            <h3 class="text-sm font-semibold text-cyan-100">Respuesta</h3>
                            <p class="mt-3 whitespace-pre-wrap text-sm leading-6 text-zinc-100">{{ $answer }}</p>
                        </div>
                    @endisset
                </div>
            </div>

            <aside class="space-y-6">
                <div class="rounded border border-zinc-800 bg-zinc-900 p-5">
                    <h2 class="text-lg font-semibold text-white">Variables necesarias</h2>
                    <div class="mt-4 space-y-3 text-sm text-zinc-300">
                        <p><span class="text-zinc-500">OPENAI_API_KEY</span></p>
                        <p><span class="text-zinc-500">SUPABASE_URL</span></p>
                        <p><span class="text-zinc-500">SUPABASE_SERVICE_ROLE_KEY</span></p>
                        <p><span class="text-zinc-500">ADMIN_API_TOKEN</span></p>
                    </div>
                </div>

                <div class="rounded border border-zinc-800 bg-zinc-900 p-5">
                    <h2 class="text-lg font-semibold text-white">Endpoints</h2>
                    <div class="mt-4 space-y-3 text-sm text-zinc-300">
                        <p><span class="text-cyan-200">POST</span> /api/documents/ingest</p>
                        <p><span class="text-cyan-200">POST</span> /api/ask</p>
                    </div>
                </div>

                <div class="rounded border border-zinc-800 bg-zinc-900 p-5">
                    <h2 class="text-lg font-semibold text-white">SQL Supabase</h2>
                    <textarea readonly rows="18" class="mt-4 w-full resize-y rounded border border-zinc-700 bg-zinc-950 p-3 font-mono text-xs leading-5 text-zinc-300">{{ $supabaseSql }}</textarea>
                </div>

                @isset($matches)
                    <div class="rounded border border-zinc-800 bg-zinc-900 p-5">
                        <h2 class="text-lg font-semibold text-white">Contextos encontrados</h2>
                        <div class="mt-4 space-y-3">
                            @forelse ($matches as $match)
                                <div class="rounded border border-zinc-800 bg-zinc-950 p-3">
                                    <p class="text-sm font-medium text-zinc-200">{{ $match['title'] ?? 'Documento' }}</p>
                                    <p class="mt-1 text-xs text-zinc-500">Similitud: {{ isset($match['similarity']) ? number_format((float) $match['similarity'], 3) : 'n/a' }}</p>
                                    <p class="mt-2 max-h-20 overflow-hidden text-xs leading-5 text-zinc-400">{{ $match['content'] ?? '' }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-zinc-400">No hubo coincidencias.</p>
                            @endforelse
                        </div>
                    </div>
                @endisset
            </aside>
        </section>
    </main>
</x-layouts.app>
