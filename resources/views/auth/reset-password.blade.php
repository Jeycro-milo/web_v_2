<x-guest-layout>
    <div class="mb-7">
        <div aria-hidden="true" class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-800">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.25 10V7.5a4.75 4.75 0 1 1 9.5 0V10m-10.25 0h11.5A1.75 1.75 0 0 1 19.75 11.75v7A1.75 1.75 0 0 1 18 20.5H6A1.75 1.75 0 0 1 4.25 18.75v-7A1.75 1.75 0 0 1 6 10h.5Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v2" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Crea una nueva contraseña</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Elige una contraseña segura para volver a acceder a tu cuenta.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Correo electrónico" class="mb-2 text-slate-700" />
            <x-text-input
                id="email"
                class="block w-full rounded-xl border-slate-300 px-4 py-3 text-base shadow-sm focus:border-teal-700 focus:ring-teal-700"
                type="email"
                name="email"
                :value="old('email', $request->email)"
                required
                autofocus
                autocomplete="username"
                :aria-invalid="$errors->has('email') ? 'true' : 'false'"
            />
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Nueva contraseña" class="mb-2 text-slate-700" />
            <x-text-input
                id="password"
                class="block w-full rounded-xl border-slate-300 px-4 py-3 text-base shadow-sm focus:border-teal-700 focus:ring-teal-700"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                :aria-invalid="$errors->has('password') ? 'true' : 'false'"
            />
            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirma la nueva contraseña" class="mb-2 text-slate-700" />
            <x-text-input
                id="password_confirmation"
                class="block w-full rounded-xl border-slate-300 px-4 py-3 text-base shadow-sm focus:border-teal-700 focus:ring-teal-700"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                :aria-invalid="$errors->has('password_confirmation') ? 'true' : 'false'"
            />
            <x-input-error id="password-confirmation-error" :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-amber-400 px-5 py-3 font-semibold text-slate-950 shadow-md shadow-amber-900/10 transition hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2">
            Guardar nueva contraseña
        </button>
    </form>

    <p class="mt-6 border-t border-slate-200 pt-5 text-center text-sm text-slate-500">
        ¿No solicitaste este cambio?
        <a href="{{ route('login') }}" class="font-medium text-teal-800 underline-offset-4 hover:text-teal-950 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">Vuelve al inicio de sesión</a>.
    </p>
</x-guest-layout>
