@extends('public.layout')

@section('title', 'Inicio')
@section('meta_title', 'Resguardo Indígena de Yascual | Yascual, Nariño, Colombia')
@section('meta_description', 'Sitio oficial del Resguardo Indígena de Yascual. Conoce su historia, cultura, eventos, proyectos, documentos y servicios para la comunidad de Yascual, Nariño.')

@push('head')
    <style>
        .puzzle-image {
            transition: opacity .45s ease;
        }

        .puzzle-layer {
            opacity: 0;
            transition: opacity .45s ease;
        }

        .puzzle-piece {
            position: relative;
            overflow: hidden;
            border: 1px solid rgb(255 255 255 / 35%);
            opacity: 0;
        }

        .puzzle-piece-image {
            position: absolute;
            width: 400%;
            height: 400%;
            max-width: none;
            object-fit: cover;
        }

        .puzzle-playing .puzzle-image {
            opacity: 0;
        }

        .puzzle-playing .puzzle-layer {
            opacity: 1;
        }

        .puzzle-playing .puzzle-piece {
            animation: puzzle-piece-assemble .65s cubic-bezier(.2, .8, .2, 1) var(--piece-delay) both;
        }

        .puzzle-playing .puzzle-piece:nth-child(4n + 1) { --piece-x: -70px; --piece-y: -55px; --piece-rotation: -14deg; }
        .puzzle-playing .puzzle-piece:nth-child(4n + 2) { --piece-x: 65px; --piece-y: -65px; --piece-rotation: 12deg; }
        .puzzle-playing .puzzle-piece:nth-child(4n + 3) { --piece-x: -60px; --piece-y: 60px; --piece-rotation: 10deg; }
        .puzzle-playing .puzzle-piece:nth-child(4n) { --piece-x: 70px; --piece-y: 55px; --piece-rotation: -12deg; }

        .puzzle-assembled .puzzle-image {
            opacity: 1;
        }

        .puzzle-assembled .puzzle-layer {
            opacity: 0;
        }

        @keyframes puzzle-piece-assemble {
            from {
                opacity: 0;
                transform: translate3d(var(--piece-x), var(--piece-y), 0) rotate(var(--piece-rotation)) scale(.75);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) rotate(0) scale(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .puzzle-layer {
                display: none;
            }

            .puzzle-image {
                opacity: 1 !important;
                transition: none;
            }
        }
    </style>
@endpush

@section('content')
    @if ($carousel)
        @php
            $carouselSlides = $carousel->items->map(fn ($item) => [
                'type' => $item->media_type,
                'url' => \Illuminate\Support\Facades\Storage::disk('public')->url($item->file_path),
                'duration' => $item->duration_seconds,
                'name' => $carousel->name.' · '.$item->original_name,
                'width' => $item->width,
                'height' => $item->height,
                'endsAt' => $carousel->ends_at?->toIso8601String(),
            ])->values();
        @endphp
        <div x-data="publicCarousel(@js($carouselSlides))" x-init="start()">
            <template x-teleport="body">
                <div
                    x-show="open"
                    x-cloak
                    x-on:keydown.window.escape="close()"
                    x-on:keydown.window.arrow-right="next()"
                    x-on:keydown.window.arrow-left="previous()"
                    x-on:resize.window="updateFrame()"
                    x-on:click.self="close()"
                    class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/50 p-3 backdrop-blur-[2px] sm:p-6"
                    role="dialog"
                    aria-modal="true"
                    aria-label="{{ $carousel->name }}"
                >
                    <div
                        x-bind:style="`width:${frameWidth}px;height:${frameHeight}px`"
                        class="flex max-h-full max-w-full flex-col overflow-hidden rounded-2xl border border-white/20 bg-slate-900 shadow-2xl shadow-black/50 transition-[width,height] duration-300"
                    >
                        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-white/10 px-3 py-2 sm:px-5">
                            <div class="min-w-0">
                                <h2 class="break-words text-xs font-semibold leading-snug text-white sm:text-sm">{{ $carousel->name }}</h2>
                                <p class="mt-0.5 text-xs text-slate-400"><span x-text="current + 1"></span> / <span x-text="slides.length"></span></p>
                            </div>
                            <button type="button" x-on:click.stop="close()" aria-label="Cerrar carrusel" title="Cerrar carrusel"
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-white/70 bg-white text-2xl font-bold leading-none text-slate-900 shadow-lg transition hover:scale-105 hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-400/70">
                                <svg aria-hidden="true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 6l12 12M18 6L6 18" />
                                </svg>
                            </button>
                        </div>
                        <div class="relative flex min-h-0 flex-1 items-center justify-center overflow-hidden bg-black">
                            <template x-for="(slide, index) in slides" :key="slide.url">
                                <template x-if="current === index">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <template x-if="slide.type === 'image'">
                                            <img :src="slide.url" :alt="slide.name" :width="slide.width || 1200" :height="slide.height || 800" loading="lazy" decoding="async" x-on:load="setAspect($event.target.naturalWidth, $event.target.naturalHeight)" class="h-full w-full object-contain" />
                                        </template>
                                        <template x-if="slide.type === 'video'">
                                            <video :src="slide.url" autoplay muted loop playsinline controls x-on:loadedmetadata="setAspect($event.target.videoWidth, $event.target.videoHeight)" class="h-full w-full object-contain"></video>
                                        </template>
                                    </div>
                                </template>
                            </template>
                            <button type="button" x-on:click="previous()" aria-label="Diapositiva anterior"
                                class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/50 text-2xl text-white backdrop-blur transition hover:bg-black/80">
                                ‹
                            </button>
                            <button type="button" x-on:click="next()" aria-label="Siguiente diapositiva"
                                class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/50 text-2xl text-white backdrop-blur transition hover:bg-black/80">
                                ›
                            </button>
                        </div>
                        <div class="shrink-0 border-t border-white/10 bg-slate-900 px-4 pb-3 pt-2 sm:px-6">
                            <div class="h-1.5 overflow-hidden rounded-full bg-white/10">
                                <template x-for="(slide, index) in slides" :key="`progress-${index}-${current}`">
                                    <template x-if="current === index">
                                        <div class="carousel-progress h-full rounded-full bg-blue-400" :style="`animation-duration: ${slide.duration}s`"></div>
                                    </template>
                                </template>
                            </div>
                            <div class="mt-2 flex items-center justify-center gap-2">
                                <template x-for="(slide, index) in slides" :key="`dot-${index}`">
                                    <button type="button" x-on:click="goTo(index)" :aria-label="`Ir a diapositiva ${index + 1}`"
                                        :class="current === index ? 'w-6 bg-blue-400' : 'w-2 bg-white/35 hover:bg-white/70'"
                                        class="h-2 rounded-full transition-all"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
    @endif

    <section class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-600">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="min-h-[420px] lg:min-h-[520px] grid grid-cols-1 lg:grid-cols-[1fr_1.5fr] gap-10 items-center">
                <div class="max-w-xl text-white">
                    <h1 class="text-3xl lg:text-5xl font-bold leading-tight">Resguardo Indígena de Yascual</h1>
                    <p class="mt-4 text-white/85 text-base lg:text-lg">Gobierno propio, identidad cultural y trabajo comunitario.</p>
                </div>
                <div id="home-puzzle-stage" class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/30">
                    <img src="{{ asset('uploads/images/IMG_20240716_105512178.jpg') }}" alt="Territorio y comunidad del Resguardo Indígena de Yascual, Nariño" class="puzzle-image w-full h-[360px] lg:h-[520px] object-cover">
                    <div class="puzzle-layer pointer-events-none absolute inset-0 z-10 grid grid-cols-4 grid-rows-4" aria-hidden="true">
                        @for ($row = 0; $row < 4; $row++)
                            @for ($column = 0; $column < 4; $column++)
                                <div class="puzzle-piece" style="--piece-delay: {{ (($row * 4) + $column) * 0.07 }}s">
                                    <img src="{{ asset('uploads/images/IMG_20240716_105512178.jpg') }}" alt="" class="puzzle-piece-image" style="left: -{{ $column * 100 }}%; top: -{{ $row * 100 }}%">
                                </div>
                            @endfor
                        @endfor
                    </div>
                    <div class="absolute top-4 right-4 z-30 rounded-3xl bg-slate-950/80 border border-white/10 p-3 backdrop-blur-xl shadow-2xl shadow-slate-950/30">
                        <img src="{{ asset('resguardo_de_yascual.png') }}" alt="Logo oficial del Resguardo Indígena de Yascual" class="h-16 w-16 object-contain" />
                    </div>
                    <div class="absolute inset-0 z-20 bg-gradient-to-r from-transparent via-transparent to-slate-900/30 rounded-[2rem] pointer-events-none"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 pb-12">
            @if ($carousel)
                <button
                    type="button"
                    x-show="available && !open"
                    x-cloak
                    x-on:click="reopen()"
                    class="mb-6 flex w-full max-w-2xl items-center gap-4 rounded-2xl border border-white/20 bg-slate-900/90 p-4 text-left text-white shadow-xl shadow-black/20 backdrop-blur transition hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-blue-400/70"
                    aria-label="Volver a abrir el carrusel"
                    title="Volver a abrir el carrusel"
                >
                    <span class="flex h-16 w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-black/50">
                        <template x-if="slides[current].type === 'image'">
                            <img :src="slides[current].url" :alt="slides[current].name" :width="slides[current].width || 1200" :height="slides[current].height || 800" loading="lazy" decoding="async" class="h-full w-full object-contain">
                        </template>
                        <template x-if="slides[current].type === 'video'">
                            <span class="text-2xl text-white" aria-hidden="true">▶</span>
                        </template>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-blue-300">Carrusel de portada</span>
                        <span class="block line-clamp-2 break-words text-base font-semibold leading-snug">{{ $carousel->name }}</span>
                    </span>
                    <span class="shrink-0 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-bold">Ver</span>
                </button>
            @endif
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-black text-slate-900">Próximos eventos</h2>
                </div>
            </div>

            <div class="space-y-3">
                @forelse ($events as $event)
                    @php
                        $startsAt = $event->starts_at ? \Illuminate\Support\Carbon::parse($event->starts_at) : null;
                    @endphp
                    <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-3">
                            @if ($event->images->isNotEmpty())
                                @php($cover = $event->images->first())
                                <a href="{{ $event->public_url }}" class="h-16 w-20 shrink-0 overflow-hidden rounded-lg" aria-label="Ver evento: {{ $event->title }}">
                                    <img src="{{ \App\Helpers\ImageHelper::url($cover->file_path) }}" alt="{{ $cover->alt_text ?: $event->title }}" width="{{ $cover->width ?: 1200 }}" height="{{ $cover->height ?: 800 }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
                                </a>
                            @endif
                            <a href="{{ $event->public_url }}" class="font-semibold hover:text-amber-800">{{ $event->title }}</a>
                        </div>
                        <div class="text-sm text-slate-600">
                            @if ($startsAt)
                                {{ $startsAt->format('d/m/Y H:i') }}
                            @else
                                Sin fecha
                            @endif
                        </div>
                        <div class="text-sm text-slate-600">
                            {{ $event->location ?: 'Lugar por confirmar' }}
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-500 shadow-sm">
                        No hay eventos próximos.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    @push('scripts')
        <script>
            const puzzleStage = document.getElementById('home-puzzle-stage');

            if (puzzleStage && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                const puzzleLayer = puzzleStage.querySelector('.puzzle-layer');

                puzzleLayer.addEventListener('animationend', (event) => {
                    if (event.target.matches('.puzzle-piece:last-child')) {
                        puzzleStage.classList.add('puzzle-assembled');
                    }
                });

                puzzleStage.classList.add('puzzle-playing');
            }
        </script>
    @endpush
    @if ($carousel)
        </div>
        <style>
            [x-cloak] { display: none !important; }
            .carousel-progress { animation-name: carousel-progress; animation-timing-function: linear; animation-fill-mode: forwards; }
            @keyframes carousel-progress { from { width: 0; } to { width: 100%; } }
        </style>
        @push('scripts')
            <script>
                window.publicCarousel = (slides) => ({
                    slides,
                    current: 0,
                    open: true,
                    available: true,
                    timer: null,
                    expirationTimer: null,
                    expiresAt: slides[0].endsAt ? new Date(slides[0].endsAt).getTime() : null,
                    aspectRatio: 16 / 9,
                    frameWidth: 800,
                    frameHeight: 568,
                    setAspect(width, height) {
                        if (width > 0 && height > 0) {
                            this.aspectRatio = width / height;
                            this.updateFrame();
                        }
                    },
                    updateFrame() {
                        const chromeHeight = 112;
                        const viewportPadding = window.innerWidth >= 640 ? 48 : 24;
                        const maxWidth = Math.min(window.innerWidth - viewportPadding, 1280);
                        const maxMediaHeight = Math.max(120, Math.min(window.innerHeight - chromeHeight - viewportPadding, window.innerHeight * 0.88 - chromeHeight));
                        const mediaWidth = Math.min(maxWidth, maxMediaHeight * this.aspectRatio);
                        const mediaHeight = mediaWidth / this.aspectRatio;
                        this.frameWidth = Math.round(mediaWidth);
                        this.frameHeight = Math.round(mediaHeight + chromeHeight);
                    },
                    schedule() {
                        window.clearTimeout(this.timer);
                        if (this.isExpired()) {
                            this.expire();
                            return;
                        }

                        const duration = this.slides[this.current].duration * 1000;
                        const remaining = this.expiresAt === null ? duration : Math.min(duration, this.expiresAt - Date.now());
                        this.timer = window.setTimeout(() => {
                            if (this.isExpired()) {
                                this.expire();
                            } else {
                                this.next();
                            }
                        }, remaining);
                    },
                    isExpired() {
                        return this.expiresAt !== null && Date.now() >= this.expiresAt;
                    },
                    scheduleExpiration() {
                        if (this.expiresAt === null) {
                            return;
                        }

                        const remaining = this.expiresAt - Date.now();
                        if (remaining <= 0) {
                            this.expire();
                            return;
                        }

                        this.expirationTimer = window.setTimeout(() => this.scheduleExpiration(), Math.min(remaining, 2147483647));
                    },
                    expire() {
                        window.clearTimeout(this.timer);
                        window.clearTimeout(this.expirationTimer);
                        this.open = false;
                        this.available = false;
                    },
                    start() {
                        this.updateFrame();
                        this.scheduleExpiration();
                        this.schedule();
                    },
                    goTo(index) {
                        this.current = index;
                        this.aspectRatio = 16 / 9;
                        this.updateFrame();
                        this.schedule();
                    },
                    next() {
                        this.goTo((this.current + 1) % this.slides.length);
                    },
                    previous() {
                        this.goTo((this.current - 1 + this.slides.length) % this.slides.length);
                    },
                    close() {
                        this.open = false;
                        window.clearTimeout(this.timer);
                    },
                    reopen() {
                        if (this.isExpired()) {
                            this.expire();
                            return;
                        }

                        this.open = true;
                        this.updateFrame();
                        this.schedule();
                    },
                });
            </script>
        @endpush
    @endif
@endsection
