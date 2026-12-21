@extends('public.layout')

@section('title', 'Autoridades y comunidad')
@section('meta_title', 'Autoridades y comunidad | Resguardo Indígena de Yascual')
@section('meta_description', 'Conoce el trabajo comunitario, las autoridades vigentes del Resguardo Indígena de Yascual y la memoria de sus periodos.')

@section('content')
    <div class="authorities-page overflow-hidden bg-gradient-to-b from-amber-50 via-white to-stone-100">
        <section class="relative overflow-hidden bg-gradient-to-b from-yellow-300 to-amber-50 fade-up">
            <div class="absolute inset-0 bg-gradient-to-r from-yellow-300/80 to-amber-100/70"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(251,191,36,0.4),transparent_55%)]"></div>

            <div class="relative mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-[380px_1fr] lg:gap-16">
                    <div class="flex justify-center lg:justify-start">
                        <div class="relative">
                            <div class="absolute inset-0 rounded-full bg-yellow-400/60 blur-3xl"></div>
                            <div class="relative h-60 w-60 overflow-hidden rounded-full bg-red-900 shadow-[0_25px_60px_rgba(0,0,0,0.25)] ring-4 ring-amber-200 lg:h-80 lg:w-80">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('images/com.jpeg') }}" alt="Proyecto" class="h-full w-full object-cover" decoding="async" fetchpriority="high">
                            </div>
                        </div>
                    </div>

                    <div class="text-center lg:text-left">
                        <h1 class="text-4xl font-black text-slate-900 md:text-5xl">Construyendo Comunidad, Preservando Tradiciones</h1>
                        <p class="mt-4 max-w-2xl text-base text-slate-700 md:text-lg lg:max-w-none">Trabajamos unidos para fortalecer nuestras raíces y construir un futuro lleno de oportunidades para toda la comunidad.</p>

                        <div class="mt-8 flex flex-wrap justify-center gap-8 lg:justify-start">
                            <div class="text-center">
                                <div class="text-3xl font-black text-amber-700">15+</div>
                                <div class="text-sm text-slate-700">Proyectos en proceso</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-black text-amber-700">20+</div>
                                <div class="text-sm text-slate-700">Proyectos completados</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-black text-amber-700">30+</div>
                                <div class="text-sm text-slate-700">Eventos comunitarios</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative z-10 -mt-10 rounded-[40px] bg-white fade-up">
            <div class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-[1fr_1.15fr] lg:gap-16">
                    <div class="h-72 overflow-hidden rounded-3xl shadow-[0_18px_40px_rgba(0,0,0,0.25)] md:h-[420px]">
                        @if ($heroImage)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($heroImage->file_path) }}" alt="Desarrollo" width="{{ $heroImage->width ?: 1200 }}" height="{{ $heroImage->height ?: 800 }}" class="h-full w-full object-cover" loading="lazy" decoding="async">
                        @else
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('images/comunidad.jpeg') }}" alt="Desarrollo" class="h-full w-full object-cover" loading="lazy" decoding="async">
                        @endif
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-slate-900 md:text-4xl">Comprometidos con el Desarrollo Integral de Nuestra Comunidad</h2>
                        <p class="mt-4 text-base text-slate-600 md:text-lg">Unidos en la preservación de nuestra herencia, forjamos un futuro sostenible para todos.</p>
                        <div class="mt-8 space-y-4">
                            <div class="barra" data-value="70">
                                <div class="text-sm font-semibold text-slate-700">Preservación Cultural y Tradiciones Ancestrales</div>
                                <div class="progress mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                                </div>
                            </div>
                            <div class="barra" data-value="85">
                                <div class="text-sm font-semibold text-slate-700">Protección del Territorio y Medio Ambiente</div>
                                <div class="progress mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                                </div>
                            </div>
                            <div class="barra" data-value="50">
                                <div class="text-sm font-semibold text-slate-700">Proyectos de Desarrollo Social</div>
                                <div class="progress mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                                </div>
                            </div>
                            <div class="barra" data-value="90">
                                <div class="text-sm font-semibold text-slate-700">Unidad y Liderazgo Comunitario</div>
                                <div class="progress mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($currentAlbum)
            <section class="relative bg-gradient-to-b from-white via-amber-50/70 to-stone-50 py-12 sm:py-16 lg:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
                    <div class="mb-6 sm:mb-8">
                        <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-800">Autoridades vigentes</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-900 sm:text-3xl lg:text-4xl">Periodo {{ $currentAlbum->year }}</h2>
                    </div>
                    @include('public.partials.project-album-design', ['album' => $currentAlbum, 'headingLevel' => 2])
                </div>
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-b from-transparent to-amber-50/80"></div>
            </section>
        @endif

        <section class="relative bg-gradient-to-b from-stone-100 via-amber-50 to-amber-100/70 py-14 sm:py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-800">Memoria de periodos anteriores</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-900 sm:text-4xl">Periodos anteriores</h2>
                    <p class="mt-4 text-base leading-7 text-slate-700 sm:text-lg">Cuando inicia un nuevo periodo, la memoria de las autoridades anteriores se conserva aquí automáticamente.</p>
                </div>

                <div class="mt-8 grid gap-5 sm:mt-10 sm:grid-cols-2 sm:gap-7 lg:grid-cols-3">
                    @forelse ($projectAlbums as $album)
                        <a href="{{ route('public.proyectos.album', $album->year) }}" class="group overflow-hidden rounded-3xl border border-amber-200/70 bg-white/90 shadow-[0_16px_38px_rgba(59,43,20,0.1)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_22px_48px_rgba(59,43,20,0.17)] focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                            <div class="relative aspect-[4/3] overflow-hidden bg-amber-100">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($album->governor_photo) }}" alt="Portada del periodo {{ $album->year }}: {{ $album->governor_name }}" width="{{ $album->governor_photo_width ?: 1200 }}" height="{{ $album->governor_photo_height ?: 800 }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                                <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/5 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-6">
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-200">Periodo {{ $album->year }}</p>
                                    <h3 class="mt-2 text-xl font-black sm:text-2xl">{{ $album->governor_name }}</h3>
                                    <p class="mt-1 text-sm text-white/85">Gobernador del Resguardo</p>
                                </div>
                            </div>
                            <div class="flex min-h-14 items-center justify-between gap-4 px-5 py-4 sm:px-6">
                                <span class="text-sm font-semibold text-amber-900">Ver periodo</span>
                                <span aria-hidden="true" class="text-xl text-amber-800 transition-transform group-hover:translate-x-1">→</span>
                            </div>
                        </a>
                    @empty
                        <p class="rounded-2xl border border-dashed border-amber-300 bg-white/70 p-6 text-center text-sm leading-6 text-slate-600 sm:col-span-2 sm:p-8 lg:col-span-3">El periodo anterior aparecerá aquí como memoria cuando inicie el nuevo equipo de autoridades.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    <style>
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.9s ease;
        }

        .fade-up.show {
            opacity: 1;
            transform: translateY(0);
        }

        .progress-fill {
            width: 0;
            transition: width 1.5s ease;
        }

        @media (prefers-reduced-motion: reduce) {
            .fade-up,
            .fade-up.show {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .progress-fill {
                width: var(--progress-width, 0%);
                transition: none;
            }
        }
    </style>

    <script>
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                entry.target.classList.add('show');

                entry.target.querySelectorAll('.barra').forEach(barra => {
                    const valor = barra.dataset.value || '0';
                    const fill = barra.querySelector('.progress-fill');
                    if (fill) {
                        fill.style.width = `${valor}%`;
                        fill.style.setProperty('--progress-width', `${valor}%`);
                    }
                });
            });
        }, { threshold: 0.3 });

        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    </script>
@endsection
