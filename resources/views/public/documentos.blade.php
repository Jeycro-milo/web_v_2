@extends('public.layout')

@section('title', 'Documentos')
@section('meta_title', 'Documentos oficiales del Resguardo Indígena de Yascual')
@section('meta_description', 'Consulta los documentos, acuerdos y publicaciones oficiales del Resguardo Indígena de Yascual por dependencia.')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-br from-slate-100 via-white to-blue-50">
        <div class="absolute right-0 top-0 h-64 w-64 rounded-full bg-blue-100/70 blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-7">
            <div class="flex items-center space-x-2 text-sm mb-6">
                <span class="text-slate-500">Inicio</span>
                <span class="text-slate-400">/</span>
                <span class="font-semibold text-blue-700">Documentos</span>
                @if($selectedCategory)
                    <span class="text-slate-400">/</span>
                    <span class="text-slate-600">{{ $categories->firstWhere('id', (int) $selectedCategory)?->name }}</span>
                @endif
            </div>

            <div class="flex items-end justify-between mb-4">
                <div>
                    <h1 class="mb-1.5 text-2xl font-black text-slate-900 md:text-3xl">Documentos</h1>
                    <p class="text-sm text-slate-600">Repositorio oficial del resguardo</p>
                </div>
            </div>

            <form method="GET" action="{{ route('public.documentos') }}" class="max-w-lg rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm">
                <div class="flex items-center space-x-2 px-2.5 py-1">
                    <span class="text-xs text-slate-500">🔎</span>
                    <input
                        type="text"
                        name="q"
                        placeholder="Buscar documentos, categorías, fechas..."
                        value="{{ $search }}"
                        class="min-w-0 flex-1 border-0 bg-transparent text-xs text-slate-900 outline-none placeholder-slate-400 focus:ring-0"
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
                <div class="sticky top-28 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center space-x-2 mb-6">
                        <span class="text-yellow-400">📁</span>
                        <h2 class="text-lg font-bold text-slate-900">Categorías</h2>
                    </div>
                    <div class="space-y-2">
                        <a
                            href="{{ route('public.documentos', array_filter(['q' => $search])) }}"
                            class="flex w-full items-center justify-between rounded-xl px-4 py-3 font-medium transition-all {{ $selectedCategory ? 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' : 'bg-blue-700 text-white shadow-sm' }}"
                        >
                            <span>Todos</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $selectedCategory ? 'bg-slate-100 text-slate-600' : 'bg-amber-300 text-slate-900' }}">{{ $totalDocuments }}</span>
                        </a>
                        @foreach ($categories as $category)
                            <a
                                href="{{ route('public.documentos', array_filter(['category' => $category->id, 'q' => $search])) }}"
                                class="flex w-full items-center justify-between rounded-xl px-4 py-3 font-medium transition-all {{ (string) $selectedCategory === (string) $category->id ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                <span>{{ $category->name }}</span>
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ (string) $selectedCategory === (string) $category->id ? 'bg-amber-300 text-slate-900' : 'bg-slate-100 text-slate-600' }}">{{ $category->documents_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <div class="lg:col-span-4">
                @if($selectedCategory)
                    <div class="mb-6 flex items-center space-x-3">
                        <span class="text-slate-500">Filtrando por:</span>
                        <span class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-bold text-blue-800">
                            {{ $categories->firstWhere('id', (int) $selectedCategory)?->name }}
                        </span>
                        <a href="{{ route('public.documentos', array_filter(['q' => $search])) }}" class="text-sm text-slate-500 transition hover:text-blue-700">Limpiar</a>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse ($documents as $document)
                        <div class="group relative rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:-translate-y-1 hover:border-blue-300 hover:shadow-xl">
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
                                    <div class="absolute inset-0 rounded-2xl bg-blue-100 blur-xl"></div>
                                    <div class="relative rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                        <span class="font-bold text-red-600">PDF</span>
                                    </div>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h3 class="mb-2 line-clamp-2 text-xl font-bold text-slate-900 transition group-hover:text-blue-700">
                                        {{ $document->title }}
                                    </h3>
                                    <p class="mb-3 line-clamp-2 text-sm text-slate-500">
                                        {{ $document->description ?? 'Documento institucional.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mb-4 flex items-center space-x-4 border-b border-slate-200 pb-4 text-xs text-slate-500">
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
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-16 text-center md:col-span-2">
                            <div class="text-slate-700 text-5xl mb-4">📄</div>
                            <h3 class="mb-2 text-2xl font-bold text-slate-900">No hay documentos</h3>
                            <p class="text-slate-500">Intenta con otros términos de búsqueda</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
