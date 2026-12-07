@extends('public.layout')

@section('title', 'Galería')
@section('meta_description', 'Explora por separado las fotografías publicadas en el sitio y el espacio preparado para integrar las publicaciones de Facebook del Resguardo Indígena de Yascual.')

@section('content')
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 to-slate-900"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS1vcGFjaXR5PSIwLjAzIiBzdHJva2Utd2lkdGg9IjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JpZCkiLz48L3N2Zz4=')] opacity-40"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-8">
            <div class="flex items-end justify-between mb-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white mb-1.5">Galería</h1>
                    <p class="text-sm text-slate-300">Momentos y memorias de nuestra comunidad, organizados por su origen.</p>
                </div>
            </div>

            <nav aria-label="Secciones de la galería" class="mb-5 grid max-w-3xl gap-3 sm:grid-cols-2">
                <a href="#galeria-sitio" class="group flex items-center gap-4 rounded-2xl border border-blue-400/30 bg-blue-500/10 p-4 transition hover:border-blue-300/60 hover:bg-blue-500/20 focus:outline-none focus:ring-4 focus:ring-blue-400/40">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-500/20 text-2xl" aria-hidden="true">🖼️</span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-bold text-white">Galería del sitio</span>
                        <span class="mt-1 block text-xs text-slate-300">Fotos y álbumes publicados aquí</span>
                    </span>
                    <span class="text-lg text-blue-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
                <a href="#galeria-facebook" class="group flex items-center gap-4 rounded-2xl border border-indigo-400/30 bg-indigo-500/10 p-4 transition hover:border-indigo-300/60 hover:bg-indigo-500/20 focus:outline-none focus:ring-4 focus:ring-indigo-400/40">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-500/20 text-2xl font-black text-blue-300" aria-hidden="true">f</span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-bold text-white">Desde Facebook</span>
                        <span class="mt-1 block text-xs text-slate-300">Espacio preparado para sus publicaciones</span>
                    </span>
                    <span class="text-lg text-indigo-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
            </nav>

            <form method="GET" action="{{ route('public.galeria') }}" class="max-w-lg backdrop-blur-xl bg-white/5 border border-white/10 rounded-lg p-1 shadow-lg">
                <div class="flex items-center space-x-2 px-2.5 py-1">
                    <span class="text-slate-400 text-xs">🔎</span>
                    <input
                        type="text"
                        name="q"
                        placeholder="Buscar imágenes por título o descripción..."
                        value="{{ $search }}"
                        class="flex-1 bg-transparent outline-none text-white placeholder-slate-400 text-xs"
                    />
                    <select name="event" class="bg-white/10 border border-white/10 text-white text-xs rounded-md px-2 py-1">
                        <option value="">Todos</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" @selected((string) $selectedEvent === (string) $event->id)>{{ $event->title }}</option>
                        @endforeach
                    </select>
                    <button class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 rounded-md transition-all text-white text-xs font-semibold">Filtrar</button>
                </div>
            </form>
        </div>
    </section>

    <section id="galeria-sitio" class="max-w-7xl mx-auto scroll-mt-28 px-6 py-8 lg:px-8">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3 border-b border-white/10 pb-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-300">Contenido del sitio</p>
                <h2 class="mt-1 text-2xl font-black text-white">Galería del Resguardo</h2>
                <p class="mt-1 text-sm text-slate-400">Imágenes y álbumes cargados para esta página.</p>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-300/20 bg-blue-400/10 px-3 py-1.5 text-xs font-semibold text-blue-200">
                <span class="h-2 w-2 rounded-full bg-blue-300" aria-hidden="true"></span>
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
                <div class="group relative backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl overflow-hidden hover:border-blue-500/50 transition-all hover:shadow-2xl hover:shadow-blue-500/20">
                    <div class="relative h-56 overflow-hidden">
                        <img
                            src="{{ \App\Helpers\ImageHelper::url($image->file_path) }}"
                            alt="{{ $image->title }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        />
                    </div>

                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <h3 class="text-base font-bold text-white flex-1">{{ $image->title }}</h3>
                            <button
                                type="button"
                                class="gallery-open flex items-center space-x-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold text-xs transition-all whitespace-nowrap"
                                data-title="{{ $image->title }}"
                                data-description="{{ $image->description ?? 'Sin descripción.' }}"
                                data-date="{{ $displayDate?->format('d/m/Y') }}"
                                data-main="{{ \App\Helpers\ImageHelper::url($image->file_path) }}"
                                data-thumb1="{{ $image->file_path_2 ? \App\Helpers\ImageHelper::url($image->file_path_2) : \App\Helpers\ImageHelper::url($image->file_path) }}"
                                data-thumb2="{{ $image->file_path_3 ? \App\Helpers\ImageHelper::url($image->file_path_3) : \App\Helpers\ImageHelper::url($image->file_path) }}"
                            >
                                <span>Ver</span>
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 bg-yellow-400 text-slate-900 rounded-full text-xs font-bold">
                                {{ $image->event?->title ?? 'General' }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $displayDate?->format('d/m/Y') }}</span>
                        </div>
                        @if($image->file_path_2 || $image->file_path_3)
                            <div class="mt-3 flex gap-2">
                                @if($image->file_path_2)
                                    <img src="{{ \App\Helpers\ImageHelper::url($image->file_path_2) }}" alt="{{ $image->title }}" class="h-12 w-16 object-cover rounded-md border border-white/10">
                                @endif
                                @if($image->file_path_3)
                                    <img src="{{ \App\Helpers\ImageHelper::url($image->file_path_3) }}" alt="{{ $image->title }}" class="h-12 w-16 object-cover rounded-md border border-white/10">
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="lg:col-span-3 backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-12 text-center">
                    <div class="text-slate-700 text-5xl mb-4">📷</div>
                    <h3 class="text-xl font-bold text-white mb-2">No hay imágenes</h3>
                    <p class="text-slate-400 text-sm">Intenta con otros términos de búsqueda</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Estado de la integración con Facebook:
         Realizado: sección visual, navegación interna y enlace externo a la página de Facebook.
         Pendiente: configurar la aplicación y permisos de Meta, obtener credenciales de forma segura,
         consultar la Graph API desde el backend y pasar las publicaciones a esta vista para mostrarlas.
         La galería del sitio ya carga imágenes propias; esta sección todavía no recibe publicaciones de Facebook. --}}
    <section id="galeria-facebook" class="scroll-mt-28 border-y border-white/10 bg-gradient-to-br from-blue-950/70 via-slate-950 to-indigo-950/60">
        <div class="mx-auto max-w-7xl px-6 py-10 lg:px-8">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-blue-300/20 bg-blue-600/20 text-3xl font-black text-blue-300" aria-hidden="true">f</span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-300">Contenido externo</p>
                        <h2 class="mt-1 text-2xl font-black text-white">Publicaciones de Facebook</h2>
                    </div>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full border border-amber-300/20 bg-amber-300/10 px-3 py-1.5 text-xs font-semibold text-amber-200">
                    <span class="h-2 w-2 rounded-full bg-amber-300" aria-hidden="true"></span>
                    En progreso · 15 %
                </span>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="flex min-h-64 flex-col justify-center rounded-2xl border border-dashed border-blue-300/25 bg-white/[0.03] p-8">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-500/10 text-3xl font-black text-blue-300" aria-hidden="true">f</span>
                    <h3 class="mt-4 text-lg font-bold text-white">Conectando la galería con Facebook</h3>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">
                        Estamos preparando la integración para mostrar aquí las publicaciones de Facebook, separadas de las fotos cargadas directamente en el sitio.
                    </p>
                    <div class="mt-6">
                        <div class="mb-2 flex items-center justify-between text-xs text-slate-400">
                            <span>Avance del desarrollo</span>
                            <span>15 %</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-label="Avance de la integración con Facebook" aria-valuemin="0" aria-valuemax="100" aria-valuenow="15">
                            <div class="h-full w-[15%] rounded-full bg-gradient-to-r from-blue-500 to-indigo-400"></div>
                        </div>
                    </div>
                </div>

                <aside class="flex flex-col justify-center rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Mientras tanto</p>
                    <h3 class="mt-2 text-xl font-bold text-white">Visita nuestras redes</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-400">
                        Consulta las novedades y publicaciones recientes directamente en la página de Facebook del Resguardo.
                    </p>
                    <a href="https://www.facebook.com/share/1CoddcVgeF/" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 font-semibold text-white transition hover:bg-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-400/40">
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
                        <img id="gallery-main" src="" alt="" class="w-full h-[460px] object-contain bg-slate-900">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <button type="button" class="gallery-thumb rounded-xl overflow-hidden border-2 border-white/20 hover:border-blue-500 transition-all">
                            <img id="gallery-thumb-1" src="" alt="" class="w-full h-32 object-cover">
                        </button>
                        <button type="button" class="gallery-thumb rounded-xl overflow-hidden border-2 border-white/20 hover:border-blue-500 transition-all">
                            <img id="gallery-thumb-2" src="" alt="" class="w-full h-32 object-cover">
                        </button>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="text-xs uppercase tracking-widest text-slate-500">Detalle</div>
                    <h3 id="gallery-title" class="text-2xl font-bold text-white"></h3>
                    <div class="text-sm text-slate-400" id="gallery-date"></div>
                    <p id="gallery-description" class="text-sm text-slate-300 leading-relaxed"></p>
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

        document.querySelectorAll('.gallery-open').forEach((button) => {
            button.addEventListener('click', () => {
                main.src = button.dataset.main;
                thumb1.src = button.dataset.thumb1;
                thumb2.src = button.dataset.thumb2;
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
                main.src = thumb.src;
                thumb.src = current;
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
