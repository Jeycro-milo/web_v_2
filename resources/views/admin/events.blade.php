@extends('admin.layout')

@section('title', 'Eventos')

@section('content')
    <div class="rounded-xl shadow-sm border border-purple-100 bg-gradient-to-br from-purple-50 via-white to-white p-6">
        <h1 class="text-2xl font-semibold text-gray-900">Eventos culturales</h1>
        <p class="text-sm text-gray-600 mt-2">Crea, edita y gestiona eventos de la agenda cultural.</p>

        <form class="mt-6 grid gap-4" method="POST" action="{{ route('events.store') }}">
            @csrf
            <input class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400" type="text" name="title" placeholder="Título del evento" required>
            <textarea class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400" name="description" rows="3" placeholder="Descripción"></textarea>
            <input class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400" type="text" name="location" placeholder="Lugar">
            <div class="grid md:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm text-gray-600 block mb-1">Fecha de inicio *</label>
                    <input class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 w-full" type="datetime-local" name="starts_at" required>
                </div>
                <div>
                    <label class="text-sm text-gray-600 block mb-1">Fecha de fin (opcional - actual por defecto)</label>
                    <input class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 w-full" type="datetime-local" name="ends_at" placeholder="Opcional">
                </div>
            </div>
            <button class="px-4 py-2 rounded-md bg-purple-600 text-white hover:bg-purple-700">Crear evento</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="font-semibold text-gray-900">Eventos registrados</h2>
        <div class="mt-4 grid gap-3">
            @forelse ($events as $event)
                <div class="border rounded-lg p-4 text-sm space-y-3">
                    <div>
                        <div class="text-gray-500">{{ $event->created_at?->format('d/m/Y') }}</div>
                        <div class="font-semibold text-gray-900">{{ $event->title }}</div>
                    </div>

                    <form class="grid md:grid-cols-2 gap-2" method="POST" action="{{ route('events.update', $event->id) }}">
                        @csrf
                        @method('PUT')
                        <input class="border border-purple-200 rounded-md px-3 py-2 md:col-span-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400" type="text" name="title" value="{{ $event->title }}" required>
                        <textarea class="border border-purple-200 rounded-md px-3 py-2 md:col-span-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400" name="description" rows="2">{{ $event->description }}</textarea>
                        <input class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400" type="text" name="location" value="{{ $event->location }}" placeholder="Lugar">
                        <div class="md:col-span-2 grid md:grid-cols-2 gap-2">
                            <div>
                                <label class="text-sm text-gray-600 block mb-1">Fecha de inicio *</label>
                                <input class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 w-full" type="datetime-local" name="starts_at" value="{{ $event->starts_at?->format('Y-m-d\TH:i') }}" required>
                            </div>
                            <div>
                                <label class="text-sm text-gray-600 block mb-1">Fecha de fin (opcional)</label>
                                <input class="border border-purple-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 w-full" type="datetime-local" name="ends_at" value="{{ $event->ends_at?->format('Y-m-d\TH:i') }}" placeholder="Dejar vacío para usar fecha actual">
                            </div>
                        </div>
                        <button class="md:col-span-2 px-3 py-1.5 rounded-md border hover:bg-gray-50">Guardar cambios</button>
                    </form>

                    <form method="POST" action="{{ route('events.destroy', $event->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1.5 rounded-md bg-red-600 text-white">Eliminar</button>
                    </form>
                </div>
            @empty
                <div class="rounded-lg border border-dashed p-6 text-sm text-gray-500">Sin eventos.</div>
            @endforelse
        </div>
    </div>
@endsection
