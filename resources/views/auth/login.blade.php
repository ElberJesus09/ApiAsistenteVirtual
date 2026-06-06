<x-layouts.app title="Ingresar">
    <main class="grid min-h-screen lg:grid-cols-[1fr_420px]">
        <section class="hidden bg-zinc-900 lg:block">
            <div class="flex h-full flex-col justify-between p-10">
                <div>
                    <div class="inline-flex h-11 w-11 items-center justify-center rounded bg-cyan-400 text-lg font-semibold text-zinc-950">AI</div>
                    <h1 class="mt-8 max-w-xl text-4xl font-semibold tracking-normal text-white">API RAG con Supabase y OpenAI</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-zinc-300">
                        Sube documentos con embeddings grandes, consulta con embeddings pequenos y responde con el modelo mini configurado.
                    </p>
                </div>

                <div class="grid max-w-2xl grid-cols-3 gap-4">
                    <div class="rounded border border-zinc-800 bg-zinc-950 p-4">
                        <p class="text-xs uppercase text-zinc-500">Carga</p>
                        <p class="mt-2 font-medium text-cyan-200">text-embedding-3-large</p>
                    </div>
                    <div class="rounded border border-zinc-800 bg-zinc-950 p-4">
                        <p class="text-xs uppercase text-zinc-500">Pregunta</p>
                        <p class="mt-2 font-medium text-sky-200">text-embedding-3-small</p>
                    </div>
                    <div class="rounded border border-zinc-800 bg-zinc-950 p-4">
                        <p class="text-xs uppercase text-zinc-500">Respuesta</p>
                        <p class="mt-2 font-medium text-rose-200">gpt-5.4-mini</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-5 py-10">
            <div class="w-full max-w-sm">
                <div class="mb-8 lg:hidden">
                    <div class="inline-flex h-11 w-11 items-center justify-center rounded bg-cyan-400 text-lg font-semibold text-zinc-950">AI</div>
                    <h1 class="mt-5 text-3xl font-semibold">API RAG</h1>
                </div>

                <h2 class="text-2xl font-semibold">Ingresar</h2>
                <p class="mt-2 text-sm text-zinc-400">Usa el usuario administrador del panel.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded border border-red-500/40 bg-red-500/10 p-3 text-sm text-red-100">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-zinc-200">Correo</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-zinc-200">Contrasena</label>
                        <input id="password" name="password" type="password" required class="mt-2 w-full rounded border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300">
                    </div>

                    <label class="flex items-center gap-3 text-sm text-zinc-300">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-zinc-700 bg-zinc-900 text-cyan-400">
                        Recordarme
                    </label>

                    <button type="submit" class="w-full rounded bg-cyan-300 px-4 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-cyan-200">Entrar</button>
                </form>

                <p class="mt-6 text-sm text-zinc-500">
                    Si aun no existe usuario, entra a <a href="{{ route('setup') }}" class="text-cyan-300 hover:text-cyan-200">crear el primer administrador</a>.
                </p>
            </div>
        </section>
    </main>
</x-layouts.app>
