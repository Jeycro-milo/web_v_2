@extends('admin.layout')

@section('title', 'Editar Usuario')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="bg-white border rounded-2xl p-6 shadow-sm mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Editar Usuario</h1>
        <p class="text-sm text-gray-600 mt-1">Actualiza la información del usuario</p>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border rounded-2xl p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.users.update.info', $user->id) }}">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $user->name) }}" 
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
                    required
                >
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email', $user->email) }}" 
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
                    required
                >
            </div>

            <!-- Contraseña -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Dejar vacío si no deseas cambiarla"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Botones -->
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.users.index') }}" 
                   class="text-sm text-gray-600 hover:underline">
                    ← Volver
                </a>

                <button 
                    type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection