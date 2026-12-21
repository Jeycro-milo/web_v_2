@extends('public.layout')

@section('title', 'Galería')
@section('meta_title', 'Galería de fotografías del Resguardo Indígena de Yascual')
@section('meta_description', 'Explora por separado las fotografías publicadas en el sitio y el espacio preparado para integrar las publicaciones de Facebook del Resguardo Indígena de Yascual.')

@section('content')
    <section class="relative overflow-hidden border-b border-[#d7dfd7] bg-gradient-to-br from-[#dce8df] via-[#f1ecdf] to-[#dce7e9]">
        <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-200/50 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-16 left-1/3 h-56 w-96 rounded-full bg-amber-200/40 blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-8">
            <div class="mb-5 flex items-end justify-between">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-emerald-900">Memoria de nuestra comunidad</p>
                    <h1 class="mb-1.5 text-3xl font-black tracking-tight text-slate-900 md:text-4xl">Galería</h1>
                    <p class="text-sm text-slate-700">Momentos y memorias de nuestra comunidad, organizados por su origen.</p>
                </div>
            </div>

            <nav aria-label="Secciones de la galería" class="mb-5 grid max-w-3xl gap-3 sm:grid-cols-2">
                <a href="#galeria-sitio" class="group flex items-center gap-4 rounded-2xl border border-[#d9d3c4] bg-[#fbf9f2] p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-400 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-emerald-200/70">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-2xl" aria-hidden="true">🖼️</span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-bold text-slate-900">Galería del sitio</span>
                        <span class="mt-1 block text-xs text-slate-600">Fotos y álbumes publicados aquí</span>
                    </span>
                    <span class="text-lg text-emerald-800 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
                <a href="#galeria-facebook" class="group flex items-center gap-4 rounded-2xl border border-[#d9d3c4] bg-[#fbf9f2] p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-blue-200/70">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-2xl font-black text-blue-800" aria-hidden="true">f</span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-bold text-slate-900">Desde Facebook</span>
                        <span class="mt-1 block text-xs text-slate-600">Espacio preparado para sus publicaciones</span>
                    </span>
                    <span class="text-lg text-blue-800 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
            </nav>

            <form method="GET" action="{{ route('public.galeria') }}" class="max-w-lg rounded-xl border border-[#d9d3c4] bg-[#fbf9f2] p-1.5 shadow-sm">
                <div class="flex items-center space-x-2 px-2.5 py-1">
                    <span class="text-xs text-slate-500">🔎</span>
                    <input
                        type="text"
                        name="q"
                        placeholder="Buscar imágenes por título o descripción..."
                        value="{{ $search }}"
                        class="min-w-0 flex-1 border-0 bg-transparent text-xs text-slate-900 outline-none placeholder-slate-400 focus:ring-0"
                    />
                    <select name="event" class="rounded-md border border-[#d9d3c4] bg-white px-2 py-1 text-xs text-slate-700">
                        <option value="">Todos</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" @selected((string) $selectedEvent === (string) $event->id)>{{ $event->title }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-md bg-emerald-800 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-900">Filtrar</button>
                </div>
            </form>
        </div>
    </section>

    <section id="galeria-sitio" class="scroll-mt-28 border-b border-[#e1dac9] bg-[#f3f0e7]">
        <div class="mx-auto max-w-7xl px-6 py-9 lg:px-8">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3 border-b border-[#d9d3c4] pb-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-800">Contenido del sitio</p>
                <h2 class="mt-1 text-2xl font-black text-slate-900">Galería del Resguardo</h2>
                <p class="mt-1 text-sm text-slate-500">Imágenes y álbumes cargados para esta página.</p>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-900">
                <span class="h-2 w-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                Publicaciones del sitio
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($images as $image)
                @php
                    $displayDate = $image->published_at
                        ? \Illuminate\Support\Carbon::parse($image->published_at)
                        : $image->created_at;
                @endphp
                <div class="group relative overflow-hidden rounded-2xl border border-[#e1dac9] bg-[#fffdf8] shadow-md shadow-slate-900/5 transition-all hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl">
                    <div class="relative h-56 overflow-hidden">
                        @if ($image->event)
                            <a href="{{ $image->event->public_url }}" aria-label="Ver evento: {{ $image->event->title }}">
                                <img
                                    src="{{ \App\Helpers\ImageHelper::url($image->file_path) }}"
                                    alt="{{ $image->alt_text ?: $image->event->title }}"
                                    width="{{ $image->width ?: 1200 }}"
                                    height="{{ $image->height ?: 800 }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                />
                            </a>
                        @else
                            <img
                                src="{{ \App\Helpers\ImageHelper::url($image->file_path) }}"
                                alt="{{ $image->alt_text ?: $image->title }}"
                                width="{{ $image->width ?: 1200 }}"
                                height="{{ $image->height ?: 800 }}"
                                loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            />
                        @endif
                    </div>

                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <h3 class="flex-1 text-base font-bold text-slate-900">{{ $image->title }}</h3>
                            <button
                                type="button"
                                class="gallery-open flex items-center space-x-1 rounded-lg bg-emerald-800 px-3 py-1.5 text-xs font-semibold text-white transition-all hover:bg-emerald-900 whitespace-nowrap"
                                data-title="{{ $image->title }}"
                                data-description="{{ $image->description ?? 'Sin descripción.' }}"
                                data-date="{{ $displayDate?->format('d/m/Y') }}"
                                data-main="{{ \App\Helpers\ImageHelper::url($image->file_path) }}"
                                data-main-alt="{{ $image->alt_text ?: $image->event?->title ?: $image->title }}"
                                data-main-width="{{ $image->width ?: 1200 }}"
                                data-main-height="{{ $image->height ?: 800 }}"
                                data-thumb1="{{ $image->file_path_2 ? \App\Helpers\ImageHelper::url($image->file_path_2) : \App\Helpers\ImageHelper::url($image->file_path) }}"
                                data-thumb1-width="{{ $image->width_2 ?: $image->width ?: 1200 }}"
                                data-thumb1-height="{{ $image->height_2 ?: $image->height ?: 800 }}"
                                data-thumb2="{{ $image->file_path_3 ? \App\Helpers\ImageHelper::url($image->file_path_3) : \App\Helpers\ImageHelper::url($image->file_path) }}"
                                data-thumb2-width="{{ $image->width_3 ?: $image->width ?: 1200 }}"
                                data-thumb2-height="{{ $image->height_3 ?: $image->height ?: 800 }}"
                                data-event-url="{{ $image->event?->public_url }}"
                            >
                                <span>Ver</span>
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-amber-200 px-3 py-1 text-xs font-bold text-amber-950">
                                {{ $image->event?->title ?? 'General' }}
                            </span>
                            <span class="text-xs text-slate-500">{{ $displayDate?->format('d/m/Y') }}</span>
                        </div>
                        @if($image->file_path_2 || $image->file_path_3)
                            <div class="mt-3 flex gap-2">
                                @if($image->file_path_2)
                                    @if ($image->event)
                                        <a href="{{ $image->event->public_url }}">
                                    @endif
                                        <img src="{{ \App\Helpers\ImageHelper::url($image->file_path_2) }}" alt="{{ $image->alt_text ?: $image->event?->title ?: $image->title }}" width="{{ $image->width_2 ?: $image->width ?: 1200 }}" height="{{ $image->height_2 ?: $image->height ?: 800 }}" loading="lazy" decoding="async" class="h-12 w-16 rounded-md border border-[#e1dac9] object-cover">
                                    @if ($image->event)
                                    </a>
                                    @endif
                                @endif
                                @if($image->file_path_3)
                                    @if ($image->event)
                                        <a href="{{ $image->event->public_url }}">
                                    @endif
                                        <img src="{{ \App\Helpers\ImageHelper::url($image->file_path_3) }}" alt="{{ $image->alt_text ?: $image->event?->title ?: $image->title }}" width="{{ $image->width_3 ?: $image->width ?: 1200 }}" height="{{ $image->height_3 ?: $image->height ?: 800 }}" loading="lazy" decoding="async" class="h-12 w-16 rounded-md border border-[#e1dac9] object-cover">
                                    @if ($image->event)
                                    </a>
                                    @endif
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-[#e1dac9] bg-[#fbf9f2] p-12 text-center lg:col-span-3">
                    <div class="text-slate-700 text-5xl mb-4">📷</div>
                    <h3 class="mb-2 text-xl font-bold text-slate-900">No hay imágenes</h3>
                    <p class="text-sm text-slate-500">Intenta con otros términos de búsqueda</p>
                </div>
            @endforelse
        </div>
        </div>
    </section>

    {{-- Estado de la integración con Facebook:
         Realizado: sección visual, navegación interna y enlace externo a la página de Facebook.
         Pendiente: configurar la aplicación y permisos de Meta, obtener credenciales de forma segura,
         consultar la Graph API desde el backend y pasar las publicaciones a esta vista para mostrarlas.
         La galería del sitio ya carga imágenes propias; esta sección todavía no recibe publicaciones de Facebook. --}}
    <section id="galeria-facebook" class="scroll-mt-28 border-y border-[#d7dfd7] bg-[#e7ede7]">
        <div class="mx-auto max-w-7xl px-6 py-10 lg:px-8">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-blue-200 bg-blue-50 text-3xl font-black text-blue-800" aria-hidden="true">f</span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700">Contenido externo</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-900">Publicaciones de Facebook</h2>
                    </div>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full border border-amber-300 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-950">
                    <span class="h-2 w-2 rounded-full bg-amber-600" aria-hidden="true"></span>
                    En progreso · 15 %
                </span>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="flex min-h-64 flex-col justify-center rounded-2xl border border-dashed border-emerald-300 bg-[#fbf9f2] p-8 shadow-sm">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-3xl font-black text-blue-800" aria-hidden="true">f</span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">Conectando la galería con Facebook</h3>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">
                        Estamos preparando la integración para mostrar aquí las publicaciones de Facebook, separadas de las fotos cargadas directamente en el sitio.
                    </p>
                    <div class="mt-6">
                        <div class="mb-2 flex items-center justify-between text-xs text-slate-500">
                            <span>Avance del desarrollo</span>
                            <span>15 %</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-slate-200" role="progressbar" aria-label="Avance de la integración con Facebook" aria-valuemin="0" aria-valuemax="100" aria-valuenow="15">
                            <div class="h-full w-[15%] rounded-full bg-gradient-to-r from-blue-500 to-indigo-400"></div>
                        </div>
                    </div>
                </div>

                <aside class="flex flex-col justify-center rounded-2xl border border-[#d9d3c4] bg-[#fbf9f2] p-6 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Mientras tanto</p>
                    <h3 class="mt-2 text-xl font-bold text-slate-900">Visita nuestras redes</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Consulta las novedades y publicaciones recientes directamente en la página de Facebook del Resguardo.
                    </p>
                    <a href="https://www.facebook.com/share/1CoddcVgeF/" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-800 px-4 py-2.5 font-semibold text-white transition hover:bg-blue-900 focus:outline-none focus:ring-4 focus:ring-blue-300/60">
                        Visitar Facebook
                        <span aria-hidden="true">↗</span>
                    </a>
                </aside>
            </div>
        </div>
    </section>

    <div id="gallery-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/90 backdrop-blur-sm">
        <div class="relative w-full max-w-5xl">
            <button id="gallery-close" class="absolute -top-12 right-0 p-2 text-white hover:text-blue-400 transition-colors">✕</button>

            <div class="grid lg:grid-cols-[1.4fr_1fr] gap-6">
                <div class="space-y-4">
                    <div class="relative bg-slate-900/60 rounded-2xl border border-white/10 overflow-hidden">
                        <img id="gallery-main" src="" alt="Fotografía ampliada de la Galería del Resguardo Indígena de Yascual" width="1200" height="800" loading="lazy" decoding="async" class="w-full h-[460px] object-contain bg-slate-900">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <button type="button" class="gallery-thumb rounded-xl overflow-hidden border-2 border-white/20 hover:border-blue-500 transition-all">
                            <img id="gallery-thumb-1" src="" alt="Miniatura uno de la Galería del Resguardo Indígena de Yascual" width="1200" height="800" loading="lazy" decoding="async" class="w-full h-32 object-cover">
                        </button>
                        <button type="button" class="gallery-thumb rounded-xl overflow-hidden border-2 border-white/20 hover:border-blue-500 transition-all">
                            <img id="gallery-thumb-2" src="" alt="Miniatura dos de la Galería del Resguardo Indígena de Yascual" width="1200" height="800" loading="lazy" decoding="async" class="w-full h-32 object-cover">
                        </button>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="text-xs uppercase tracking-widest text-slate-500">Detalle</div>
                    <h3 id="gallery-title" class="text-2xl font-bold text-white"></h3>
                    <div class="text-sm text-slate-400" id="gallery-date"></div>
                    <p id="gallery-description" class="text-sm text-slate-300 leading-relaxed"></p>
                    <a id="gallery-event-link" href="#" class="hidden font-semibold text-amber-300 hover:text-amber-200">Ver página del evento <span aria-hidden="true" class="ml-1">→</span></a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('gallery-modal');
        const main = document.getElementById('gallery-main');
        const thumb1 = document.getElementById('gallery-thumb-1');
        const thumb2 = document.getElementById('gallery-thumb-2');
        const title = document.getElementById('gallery-title');
        const description = document.getElementById('gallery-description');
        const date = document.getElementById('gallery-date');
        const eventLink = document.getElementById('gallery-event-link');

        document.querySelectorAll('.gallery-open').forEach((button) => {
            button.addEventListener('click', () => {
                main.src = button.dataset.main;
                main.alt = button.dataset.mainAlt || button.dataset.title;
                main.width = Number(button.dataset.mainWidth) || 1200;
                main.height = Number(button.dataset.mainHeight) || 800;
                thumb1.src = button.dataset.thumb1;
                thumb2.src = button.dataset.thumb2;
                thumb1.alt = button.dataset.mainAlt || button.dataset.title;
                thumb2.alt = button.dataset.mainAlt || button.dataset.title;
                thumb1.width = Number(button.dataset.thumb1Width) || 1200;
                thumb1.height = Number(button.dataset.thumb1Height) || 800;
                thumb2.width = Number(button.dataset.thumb2Width) || 1200;
                thumb2.height = Number(button.dataset.thumb2Height) || 800;
                eventLink.href = button.dataset.eventUrl || '#';
                eventLink.classList.toggle('hidden', !button.dataset.eventUrl);
                title.textContent = button.dataset.title;
                description.textContent = button.dataset.description;
                date.textContent = button.dataset.date || '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        document.getElementById('gallery-close').addEventListener('click', () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });

        [thumb1, thumb2].forEach((thumb) => {
            thumb.parentElement.addEventListener('click', () => {
                const current = main.src;
                const currentWidth = main.width;
                const currentHeight = main.height;
                main.src = thumb.src;
                main.width = thumb.width;
                main.height = thumb.height;
                thumb.src = current;
                thumb.width = currentWidth;
                thumb.height = currentHeight;
            });
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    </script>
@endsection
