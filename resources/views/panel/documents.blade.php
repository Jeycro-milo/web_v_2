@extends('admin.layout')

@section('title', 'Subir documentos')

@section('content')
    <div class="bg-white border rounded-xl p-6">
        <h1 class="text-2xl font-semibold">Subir documentos</h1>
        <p class="text-sm text-slate-600 mt-2">Solo usuarios autenticados pueden subir documentos.</p>

        <form class="mt-6 grid gap-4" method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf
            <select class="border rounded-md px-3 py-2" name="document_category_id" required>
                <option value="">Categoría</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <input class="border rounded-md px-3 py-2" type="text" name="title" placeholder="Nombre del documento" required>
            <textarea class="border rounded-md px-3 py-2" name="description" rows="3" placeholder="Descripción"></textarea>
            <input class="border rounded-md px-3 py-2" type="file" name="file" accept="application/pdf" required>
            <button class="px-4 py-2 rounded-md bg-slate-900 text-white">Subir documento</button>
        </form>
    </div>

    <div class="bg-white border rounded-xl p-6">
        <h2 class="font-semibold">Últimos documentos</h2>
        <div class="mt-4 grid gap-3">
            @forelse ($documents as $document)
                <div class="border rounded-lg p-4 text-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-slate-500">{{ $document->created_at?->format('d/m/Y') }}</div>
                            <div class="font-semibold">{{ $document->title }}</div>
                        </div>
                        <a href="{{ route('documents.download.public', $document->id) }}" class="px-3 py-1.5 rounded-md border">Descargar</a>
                    </div>

                    <form class="grid md:grid-cols-2 gap-2" method="POST" action="{{ route('documents.update', $document->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <select class="border rounded-md px-3 py-2" name="document_category_id">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($document->document_category_id === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <input class="border rounded-md px-3 py-2" type="text" name="title" value="{{ $document->title }}" required>
                        <textarea class="border rounded-md px-3 py-2 md:col-span-2" name="description" rows="2">{{ $document->description }}</textarea>
                        <input class="border rounded-md px-3 py-2 md:col-span-2" type="file" name="file" accept="application/pdf">
                        <button class="md:col-span-2 px-3 py-1.5 rounded-md border">Guardar cambios</button>
                    </form>

                    <form method="POST" action="{{ route('documents.destroy', $document->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1.5 rounded-md bg-red-600 text-white">Eliminar</button>
                    </form>
                </div>
            @empty
                <div class="rounded-lg border border-dashed p-6 text-sm text-slate-500">Sin documentos.</div>
            @endforelse
        </div>
    </div>
@endsection
