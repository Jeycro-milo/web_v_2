<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" sizes="357x497" href="{{ asset('resguardo_de_yascual.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('resguardo_de_yascual.png') }}">

        <title>{{ config('app.name', 'Resguardo Indígena de Yascual') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#071a20] font-sans text-slate-900 antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-teal-900/70 via-[#071a20] to-[#030b10]"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -left-24 top-1/4 h-64 w-64 rounded-full bg-emerald-500/10 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -right-24 bottom-1/4 h-64 w-64 rounded-full bg-amber-400/10 blur-3xl"></div>

            <main class="relative z-10 w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-7 flex flex-col items-center text-center text-white no-underline focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 focus-visible:ring-offset-4 focus-visible:ring-offset-[#071a20]">
                    <span aria-hidden="true" class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl border border-amber-200/30 bg-amber-300/10 text-2xl font-bold text-amber-200 shadow-lg shadow-black/20">Y</span>
                    <span class="text-lg font-semibold tracking-wide">Resguardo Indígena de Yascual</span>
                    <span class="mt-1 text-sm text-slate-300">Portal de la comunidad</span>
                </a>

                <section class="rounded-2xl border border-white/70 bg-white p-6 shadow-2xl shadow-black/30 sm:p-8">
                    {{ $slot }}
                </section>

                <p class="mt-6 text-center text-xs leading-relaxed text-slate-400">
                    Si necesitas ayuda para acceder a tu cuenta, comunícate con la administración del resguardo.
                </p>
            </main>
        </div>
    </body>
</html>
