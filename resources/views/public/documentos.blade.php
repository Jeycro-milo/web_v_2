@extends('public.layout')

@section('title', 'Documentos')

@section('content')
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 to-slate-900"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS1vcGFjaXR5PSIwLjAzIiBzdHJva2Utd2lkdGg9IjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JpZCkiLz48L3N2Zz4=')] opacity-40"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-7">
            <div class="flex items-center space-x-2 text-sm mb-6">
                <span class="text-slate-400">Inicio</span>
                <span class="text-slate-600">/</span>
                <span class="text-blue-400 font-semibold">Documentos</span>
                @if($selectedCategory)
                    <span class="text-slate-600">/</span>
                    <span class="text-slate-300">{{ $categories->firstWhere('id', (int) $selectedCategory)?->name }}</span>
                @endif
            </div>

            <div class="flex items-end justify-between mb-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-white mb-1.5">Documentos</h1>
                    <p class="text-sm text-slate-300">Repositorio oficial del resguardo</p>
                </div>
            </div>

            <form method="GET" action="{{ route('public.documentos') }}" class="max-w-lg backdrop-blur-xl bg-white/5 border border-white/10 rounded-lg p-1 shadow-lg">
                <div class="flex items-center space-x-2 px-2.5 py-1">
                    <span class="text-slate-400 text-xs">🔎</span>
                    <input
                        type="text"
                        name="q"
                        placeholder="Buscar documentos, categorías, fechas..."
                        value="{{ $search }}"
                        class="flex-1 bg-transparent outline-none text-white placeholder-slate-400 text-xs"
                    />
                    @if($selectedCategory)
                        <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    @endif
                    <button class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 rounded-md transition-all text-white text-xs font-semibold">Buscar</button>
                </div>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 lg:px-8 py-4">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <aside class="lg:col-span-1">
                <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 sticky top-28">
                    <div class="flex items-center space-x-2 mb-6">
                        <span class="text-yellow-400">📁</span>
                        <h2 class="text-lg font-bold text-white">Categorías</h2>
                    </div>
                    <div class="space-y-2">
                        <a
                            href="{{ route('public.documentos', array_filter(['q' => $search])) }}"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-all {{ $selectedCategory ? 'text-slate-300 hover:bg-white/5 hover:text-white' : 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' }}"
                        >
                            <span>Todos</span>
                            <span class="text-xs px-2.5 py-1 rounded-full font-bold {{ $selectedCategory ? 'bg-white/5' : 'bg-yellow-400 text-slate-900' }}">{{ $totalDocuments }}</span>
                        </a>
                        @foreach ($categories as $category)
                            <a
                                href="{{ route('public.documentos', array_filter(['category' => $category->id, 'q' => $search])) }}"
                                class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-all {{ (string) $selectedCategory === (string) $category->id ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                            >
                                <span>{{ $category->name }}</span>
                                <span class="text-xs px-2.5 py-1 rounded-full font-bold {{ (string) $selectedCategory === (string) $category->id ? 'bg-yellow-400 text-slate-900' : 'bg-white/5' }}">{{ $category->documents_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <div class="lg:col-span-4">
                @if($selectedCategory)
                    <div class="mb-6 flex items-center space-x-3">
                        <span class="text-slate-400">Filtrando por:</span>
                        <span class="px-4 py-2 bg-blue-600/20 border border-blue-500/30 text-blue-300 rounded-xl text-sm font-bold">
                            {{ $categories->firstWhere('id', (int) $selectedCategory)?->name }}
                        </span>
                        <a href="{{ route('public.documentos', array_filter(['q' => $search])) }}" class="text-sm text-slate-400 hover:text-white transition">Limpiar</a>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse ($documents as $document)
                        <div class="relative group backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl p-6 hover:border-blue-500/50 transition-all hover:shadow-2xl hover:shadow-blue-500/20">
                            @if ($loop->first)
                                <div class="absolute -top-3 -right-3">
                                    <div class="relative">
                                        <div class="absolute inset-0 bg-yellow-400 rounded-full blur-lg opacity-75"></div>
                                        <div class="relative bg-yellow-400 rounded-full px-2 py-1 text-xs font-bold text-slate-900">Destacado</div>
                                    </div>
                                </div>
                            @endif

                            <div class="flex items-start space-x-4 mb-4">
                                <div class="relative">
                                    <div class="absolute inset-0 bg-blue-600 rounded-2xl blur-xl opacity-50 group-hover:opacity-75 transition"></div>
                                    <div class="relative p-4 bg-slate-900/50 backdrop-blur-xl rounded-2xl border border-white/10">
                                        <span class="text-red-400 font-bold">PDF</span>
                                    </div>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xl font-bold text-white mb-2 line-clamp-2 group-hover:text-blue-300 transition">
                                        {{ $document->title }}
                                    </h3>
                                    <p class="text-sm text-slate-400 mb-3 line-clamp-2">
                                        {{ $document->description ?? 'Documento institucional.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4 text-xs text-slate-400 mb-4 pb-4 border-b border-white/10">
                                <span class="flex items-center space-x-1">
                                    <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
                                    <span>{{ $document->category?->name ?? 'General' }}</span>
                                </span>
                                <span class="flex items-center space-x-1">
                                    <span>🕒</span>
                                    <span>{{ $document->created_at?->format('d M Y') }}</span>
                                </span>
                                <span class="ml-auto font-bold">PDF</span>
                            </div>

                            <a href="{{ route('documents.download.public', $document->id) }}" class="w-full flex items-center justify-center space-x-2 px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:scale-105">
                                <span>Descargar Documento</span>
                            </a>
                        </div>
                    @empty
                        <div class="md:col-span-2 backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-16 text-center">
                            <div class="text-slate-700 text-5xl mb-4">📄</div>
                            <h3 class="text-2xl font-bold text-white mb-2">No hay documentos</h3>
                            <p class="text-slate-400">Intenta con otros términos de búsqueda</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
