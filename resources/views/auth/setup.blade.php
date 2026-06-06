<x-layouts.app title="Crear administrador">
    <main class="flex min-h-screen items-center justify-center px-5 py-10">
        <div class="w-full max-w-md">
            <div class="mb-8">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded bg-cyan-400 text-lg font-semibold text-zinc-950">AI</div>
                <h1 class="mt-5 text-3xl font-semibold">Crear primer administrador</h1>
                <p class="mt-2 text-sm leading-6 text-zinc-400">Esta pantalla solo funciona mientras no exista ningun usuario registrado.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded border border-red-500/40 bg-red-500/10 p-3 text-sm text-red-100">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('setup.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-200">Nombre</label>
                    <input id="name" name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-200">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-200">Contrasena</label>
                    <input id="password" name="password" type="password" required class="mt-2 w-full rounded border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-zinc-200">Confirmar contrasena</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 w-full rounded border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300">
                </div>

                <button type="submit" class="w-full rounded bg-cyan-300 px-4 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-cyan-200">Crear y entrar</button>
            </form>
        </div>
    </main>
</x-layouts.app>
