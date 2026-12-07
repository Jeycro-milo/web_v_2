@extends('admin.layout')

@section('title', 'PQRS')

@section('content')
    <div class="rounded-xl shadow-sm border border-rose-100 bg-gradient-to-br from-rose-50 via-white to-white p-6">
        <h1 class="text-2xl font-semibold text-gray-900">PQRS</h1>
        <p class="text-sm text-gray-600 mt-2">Revisa peticiones, quejas, reclamos y sugerencias.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="font-semibold text-gray-900">Solicitudes recibidas</h2>
        <div class="mt-4 grid gap-3">
            @forelse ($pqrs as $item)
                <div class="border rounded-lg p-4 text-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-gray-500">{{ $item->created_at?->format('d/m/Y') }}</div>
                            <div class="font-semibold text-gray-900">{{ ucfirst($item->type) }} · {{ $item->subject }}</div>
                            <div class="text-gray-500">{{ $item->name }} ({{ $item->email }})</div>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">{{ $item->status ?? 'pendiente' }}</span>
                    </div>
                    <p class="text-gray-700">{{ $item->message }}</p>

                    <form class="grid md:grid-cols-2 gap-2" method="POST" action="{{ route('admin.pqrs.update', $item->id) }}">
                        @csrf
                        @method('PUT')
                        <select class="border border-rose-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:border-rose-400" name="status">
                            <option value="pendiente" @selected($item->status === 'pendiente')>Pendiente</option>
                            <option value="confirmado" @selected($item->status === 'confirmado')>Confirmado</option>
                            <option value="respondido" @selected($item->status === 'respondido')>Respondido</option>
                        </select>
                        <input class="border border-rose-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:border-rose-400" type="number" name="handled_by" value="{{ $item->handled_by }}" placeholder="ID usuario encargado">
                        <button class="md:col-span-2 px-3 py-1.5 rounded-md border hover:bg-gray-50">Actualizar</button>
                    </form>

                    <form method="POST" action="{{ route('admin.pqrs.destroy', $item->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1.5 rounded-md bg-red-600 text-white">Eliminar</button>
                    </form>
                </div>
            @empty
                <div class="rounded-lg border border-dashed p-6 text-sm text-gray-500">Sin PQRS.</div>
            @endforelse
        </div>
    </div>
@endsection
