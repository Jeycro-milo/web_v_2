@extends('admin.layout')

@section('title', 'Crear categorías')

@section('content')
    <div class="bg-white border rounded-xl p-6">
        <h1 class="text-2xl font-semibold">Categorías</h1>
        <p class="text-sm text-slate-600 mt-2">Crea categorías para organizar los documentos.</p>

        <form class="mt-6 grid gap-4" method="POST" action="{{ route('document-categories.store') }}">
            @csrf
            <input class="border rounded-md px-3 py-2" type="text" name="name" placeholder="Nombre de la categoría" required>
            <textarea class="border rounded-md px-3 py-2" name="description" rows="3" placeholder="Descripción"></textarea>
            <button class="px-4 py-2 rounded-md bg-slate-900 text-white">Crear categoría</button>
        </form>
    </div>

    <div class="bg-white border rounded-xl p-6">
        <h2 class="font-semibold">Categorías registradas</h2>
        <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm">
            @forelse ($categories as $category)
                <div class="border rounded-lg p-4 space-y-3">
                    <div>
                        <div class="text-slate-500">{{ $category->created_at?->format('d/m/Y') }}</div>
                        <div class="font-semibold">{{ $category->name }}</div>
                    </div>
                    <form class="grid gap-2" method="POST" action="{{ route('document-categories.update', $category->id) }}">
                        @csrf
                        @method('PUT')
                        <input class="border rounded-md px-3 py-2" type="text" name="name" value="{{ $category->name }}" required>
                        <textarea class="border rounded-md px-3 py-2" name="description" rows="2">{{ $category->description }}</textarea>
                        <button class="px-3 py-1.5 rounded-md border">Guardar cambios</button>
                    </form>
                    <form method="POST" action="{{ route('document-categories.destroy', $category->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1.5 rounded-md bg-red-600 text-white">Eliminar</button>
                    </form>
                </div>
            @empty
                <div class="rounded-lg border border-dashed p-6 text-sm text-slate-500">Sin categorías.</div>
            @endforelse
        </div>
    </div>
@endsection
