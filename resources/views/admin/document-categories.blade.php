@extends('admin.layout')

@section('title', 'Categorías')

@section('content')
    <div class="rounded-xl shadow-sm border border-cyan-100 bg-gradient-to-br from-cyan-50 via-white to-white p-6">
        <h1 class="text-2xl font-semibold text-gray-900">Categorías de documentos</h1>
        <p class="text-sm text-gray-600 mt-2">Crea y organiza categorías para los PDF.</p>

        <form class="mt-6 grid gap-4" method="POST" action="{{ route('document-categories.store') }}">
            @csrf
            <input class="border border-cyan-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400" type="text" name="name" placeholder="Nombre de la categoría" required>
            <textarea class="border border-cyan-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400" name="description" rows="3" placeholder="Descripción"></textarea>
            <button class="px-4 py-2 rounded-md bg-cyan-600 text-white hover:bg-cyan-700">Crear categoría</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="font-semibold text-gray-900">Categorías registradas</h2>
        <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm">
            @forelse ($categories as $category)
                <div class="border rounded-lg p-4 space-y-3">
                    <div>
                        <div class="text-gray-500">{{ $category->created_at?->format('d/m/Y') }}</div>
                        <div class="font-semibold text-gray-900">{{ $category->name }}</div>
                    </div>
                    <form class="grid gap-2" method="POST" action="{{ route('document-categories.update', $category->id) }}">
                        @csrf
                        @method('PUT')
                        <input class="border border-cyan-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400" type="text" name="name" value="{{ $category->name }}" required>
                        <textarea class="border border-cyan-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400" name="description" rows="2">{{ $category->description }}</textarea>
                        <button class="px-3 py-1.5 rounded-md border hover:bg-gray-50">Guardar cambios</button>
                    </form>
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('document-categories.destroy', $category->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-md bg-red-600 text-white {{ $category->documents_count > 0 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $category->documents_count > 0 ? 'disabled' : '' }}>
                                Eliminar
                            </button>
                        </form>
                        @if ($category->documents_count > 0)
                            <span class="text-xs text-gray-500">{{ $category->documents_count }} documento(s) asociados</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-dashed p-6 text-sm text-gray-500">Sin categorías.</div>
            @endforelse
        </div>
    </div>
@endsection
