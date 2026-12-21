@extends('public.layout')

@section('title', $event->title)
@section('meta_title', $event->title.' | Eventos del Resguardo Indígena de Yascual')
@section('meta_description', $metaDescription)
@section('meta_image', $metaImage)
@section('meta_image_alt', $metaImageAlt)
@section('og_type', 'event')
@section('canonical_url', $event->public_url)

@section('content')
    <main class="bg-gradient-to-b from-amber-50 via-stone-50 to-white">
        <article class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-10 lg:py-16">
            <a href="{{ route('public.cultura') }}" class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-white/80 px-4 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-100">
                <span aria-hidden="true">←</span> Eventos culturales
            </a>

            <header class="mt-8 rounded-3xl border border-amber-100 bg-white p-6 shadow-sm sm:p-10">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-amber-800">Evento cultural</p>
                <h1 class="mt-3 text-3xl font-black text-slate-900 sm:text-5xl">{{ $event->title }}</h1>
                <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600">
                    @if ($event->starts_at)
                        <time datetime="{{ $event->starts_at->toIso8601String() }}">
                            {{ $event->starts_at->format('d/m/Y H:i') }}
                        </time>
                    @else
                        <span>Fecha por confirmar</span>
                    @endif
                    @if ($event->ends_at)
                        <time datetime="{{ $event->ends_at->toIso8601String() }}">
                            Hasta {{ $event->ends_at->format('d/m/Y H:i') }}
                        </time>
                    @endif
                    @if ($event->location)
                        <span>{{ $event->location }}</span>
                    @endif
                </div>
                @if ($event->description)
                    <div class="mt-6 max-w-3xl whitespace-pre-line leading-8 text-slate-700">{{ $event->description }}</div>
                @endif
            </header>

            @if ($images->isNotEmpty())
                <section class="mt-8" aria-labelledby="event-images-title">
                    <h2 id="event-images-title" class="mb-5 text-2xl font-bold text-slate-900">Imágenes del evento</h2>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($images as $image)
                            <figure class="overflow-hidden rounded-2xl border border-amber-100 bg-white shadow-sm">
                                <img
                                    src="{{ $image['url'] }}"
                                    alt="{{ $image['alt'] }}"
                                    width="{{ $image['width'] }}"
                                    height="{{ $image['height'] }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-[4/3] w-full object-cover"
                                >
                                <figcaption class="p-3 text-sm text-slate-600">{{ $image['alt'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </section>
            @endif
        </article>
    </main>

    <script type="application/ld+json">@json($eventSchema)</script>
@endsection
