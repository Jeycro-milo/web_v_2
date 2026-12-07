@extends('admin.layout')

@section('title', 'Info cultural')

@section('content')
    <div class="rounded-xl shadow-sm border border-teal-100 bg-gradient-to-br from-teal-50 via-white to-white p-6">
        <h1 class="text-2xl font-semibold text-gray-900">Información cultural</h1>
        <p class="text-sm text-gray-600 mt-2">Himno, cultura, institucional y eventos destacados.</p>

        <form class="mt-6 grid gap-4" method="POST" action="{{ route('admin.cultural-info.store') }}">
            @csrf
            <input class="border border-teal-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400" type="text" name="key" placeholder="Clave (ej: himno, cultura)" required>
            <textarea class="border border-teal-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400" name="content" rows="4" placeholder="Contenido"></textarea>
            <button class="px-4 py-2 rounded-md bg-teal-600 text-white hover:bg-teal-700">Guardar</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="font-semibold text-gray-900">Secciones registradas</h2>
        <div class="mt-4 grid gap-3">
            @forelse ($infos as $info)
                <div class="border rounded-lg p-4 text-sm space-y-3">
                    <div>
                        <div class="text-gray-500">{{ $info->created_at?->format('d/m/Y') }}</div>
                        <div class="font-semibold text-gray-900">{{ $info->key }}</div>
                    </div>

                    <form class="grid gap-2" method="POST" action="{{ route('admin.cultural-info.update', $info->id) }}">
                        @csrf
                        @method('PUT')
                        <input class="border border-teal-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400" type="text" name="key" value="{{ $info->key }}" required>
                        <textarea class="border border-teal-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400" name="content" rows="3">{{ $info->content }}</textarea>
                        <button class="px-3 py-1.5 rounded-md border hover:bg-gray-50">Guardar cambios</button>
                    </form>

                    <form method="POST" action="{{ route('admin.cultural-info.destroy', $info->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1.5 rounded-md bg-red-600 text-white">Eliminar</button>
                    </form>
                </div>
            @empty
                <div class="rounded-lg border border-dashed p-6 text-sm text-gray-500">Sin información.</div>
            @endforelse
        </div>
    </div>
@endsection
