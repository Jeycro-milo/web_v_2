@extends('public.layout')

@section('title', 'Juegos del Resguardo')
@section('meta_title', 'Juegos del Resguardo Indígena de Yascual')
@section('meta_description', 'Explora juegos para aprender y compartir la cultura, la memoria y los saberes del Resguardo Indígena de Yascual.')

@section('content')
    <section class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950">
        <div class="mx-auto max-w-6xl px-6 py-14 lg:px-8">
            <header class="mx-auto mb-10 max-w-3xl text-center">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-yellow-300">Aprender jugando</p>
                <h1 class="mt-3 text-4xl font-black text-white md:text-5xl">Juegos del Resguardo</h1>
                <p class="mt-4 text-lg leading-relaxed text-slate-300">
                    Descubre palabras, historias y saberes de nuestra comunidad. Elige una actividad para comenzar.
                </p>
            </header>

            <blockquote class="mx-auto mb-10 max-w-4xl rounded-2xl border border-yellow-300/20 bg-yellow-300/5 px-6 py-5 text-center shadow-lg sm:px-10">
                <p class="text-lg font-medium leading-relaxed text-yellow-100 md:text-xl">
                    «Jugamos para que nuestra memoria siga viva: cada palabra y cada historia nos conecta con quienes nos enseñaron, fortalece nuestra identidad y nos inspira a cuidar el territorio.»
                </p>
            </blockquote>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <article class="flex flex-col rounded-2xl border border-yellow-300/30 bg-gradient-to-br from-yellow-400/15 to-slate-900 p-6 shadow-xl">
                    <div class="text-4xl" aria-hidden="true">🧩</div>
                    <h2 class="mt-4 text-xl font-bold text-white">Crucigrama cultural</h2>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-300">
                        Resuelve cinco niveles con palabras sobre el territorio, la comunidad y nuestros saberes.
                    </p>
                    <a href="{{ route('public.juegos.crucigrama') }}" class="mt-6 inline-flex min-h-11 items-center justify-center rounded-xl bg-yellow-400 px-4 py-2.5 font-bold text-slate-950 transition hover:bg-yellow-300 focus:outline-none focus:ring-4 focus:ring-yellow-200/70">
                        Jugar crucigrama
                        <span class="ml-2" aria-hidden="true">→</span>
                    </a>
                </article>

                <article class="flex flex-col rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="text-4xl" aria-hidden="true">🧠</div>
                    <h2 class="mt-4 text-xl font-bold text-white">Memoria ancestral</h2>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-300">Un reto para encontrar parejas y recordar elementos de nuestra cultura.</p>
                    <span class="mt-6 inline-flex min-h-11 items-center justify-center rounded-xl border border-white/10 bg-slate-950/50 px-4 py-2.5 text-sm font-semibold text-slate-400" aria-label="Memoria ancestral: próximamente">
                        Próximamente
                    </span>
                </article>

                <article class="flex flex-col rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="text-4xl" aria-hidden="true">💬</div>
                    <h2 class="mt-4 text-xl font-bold text-white">Trivia cultural</h2>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-300">Pon a prueba lo que sabes sobre la historia y las tradiciones de Yascual.</p>
                    <span class="mt-6 inline-flex min-h-11 items-center justify-center rounded-xl border border-white/10 bg-slate-950/50 px-4 py-2.5 text-sm font-semibold text-slate-400" aria-label="Trivia cultural: próximamente">
                        Próximamente
                    </span>
                </article>

                <article class="flex flex-col rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="text-4xl" aria-hidden="true">🔎</div>
                    <h2 class="mt-4 text-xl font-bold text-white">Sopa de letras</h2>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-300">Busca palabras relacionadas con el territorio y la vida comunitaria.</p>
                    <span class="mt-6 inline-flex min-h-11 items-center justify-center rounded-xl border border-white/10 bg-slate-950/50 px-4 py-2.5 text-sm font-semibold text-slate-400" aria-label="Sopa de letras: próximamente">
                        Próximamente
                    </span>
                </article>
            </div>

            <p class="mt-8 text-center text-sm text-slate-400">
                Los demás juegos se habilitarán cuando estén listos.
            </p>
        </div>
    </section>
@endsection
