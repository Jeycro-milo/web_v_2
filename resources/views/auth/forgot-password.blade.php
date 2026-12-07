<x-guest-layout>
    <div class="mb-7">
        <div aria-hidden="true" class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-800">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 7.5 12 13l7.5-5.5M5.25 5.25h13.5A1.75 1.75 0 0 1 20.5 7v10a1.75 1.75 0 0 1-1.75 1.75H5.25A1.75 1.75 0 0 1 3.5 17V7a1.75 1.75 0 0 1 1.75-1.75Z" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">¿Olvidaste tu contraseña?</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Escribe el correo asociado a tu cuenta. Si existe una cuenta con esa dirección, te enviaremos un enlace para crear una contraseña nueva.
        </p>
    </div>

    @if (session('status'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-5 text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Correo electrónico" class="mb-2 text-slate-700" />
            <x-text-input
                id="email"
                class="block w-full rounded-xl border-slate-300 px-4 py-3 text-base shadow-sm placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="nombre@correo.com"
                required
                autofocus
                autocomplete="email"
                aria-describedby="email-help"
                :aria-invalid="$errors->has('email') ? 'true' : 'false'"
            />
            <p id="email-help" class="mt-2 text-xs leading-5 text-slate-500">Revisa también la carpeta de correo no deseado.</p>
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-amber-400 px-5 py-3 font-semibold text-slate-950 shadow-md shadow-amber-900/10 transition hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2">
            Enviar enlace de recuperación
        </button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded font-medium text-teal-800 underline-offset-4 hover:text-teal-950 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
            <span aria-hidden="true">&larr;</span>
            Volver a iniciar sesión
        </a>
    </div>
</x-guest-layout>
