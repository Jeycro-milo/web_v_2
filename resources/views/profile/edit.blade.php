@extends('public.layout')

@section('title', 'Perfil de Usuario')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-slate-800">
    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-2xl md:text-4xl font-bold text-white mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">
                    Mi Perfil
                </h1>
                <p class="text-lg md:text-xl text-slate-200 max-w-2xl mx-auto leading-relaxed" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">
                    Nuestras raíces nos conectan con la tierra, nuestra cultura nos guía hacia el futuro
                </p>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 shadow-2xl overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                    <h2 class="text-xl font-bold text-white mb-2">{{ auth()->user()->name }}</h2>
                    <p class="text-slate-300">{{ auth()->user()->role?->name === 'super_admin' ? 'Super Administrador' : 'Administrador' }}</p>
                </div>

                <!-- Profile Form -->
                <div class="space-y-6">
                    <!-- Update Profile Information -->
                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <h3 class="text-lg font-semibold text-white mb-4">Información del Perfil</h3>
                        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                            @csrf
                            @method('patch')

                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-slate-200 mb-1">Nombre</label>
                                    <input id="name" name="name" type="text" class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" value="{{ old('name', $user->name) }}" required autofocus>
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-slate-200 mb-1">Correo Electrónico</label>
                                    <input id="email" name="email" type="email" class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-3 mt-3">
                                    <p class="text-yellow-200 text-xs">
                                        Tu dirección de correo electrónico no está verificada.
                                        <button form="send-verification" class="underline hover:text-yellow-100 text-xs">Haz clic aquí para reenviar el correo de verificación.</button>
                                    </p>
                                </div>
                            @endif

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200 shadow-lg hover:shadow-xl text-sm">
                                    Actualizar Perfil
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Update Password -->
                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <h3 class="text-lg font-semibold text-white mb-4">Cambiar Contraseña</h3>
                        <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                            @csrf
                            @method('put')

                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-slate-200 mb-1">Contraseña Actual</label>
                                    <input id="current_password" name="current_password" type="password" class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                                    @error('current_password')
                                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password" class="block text-sm font-medium text-slate-200 mb-1">Nueva Contraseña</label>
                                    <input id="password" name="password" type="password" class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                                    @error('password')
                                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-slate-200 mb-1">Confirmar Nueva Contraseña</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                                @error('password_confirmation')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition duration-200 shadow-lg hover:shadow-xl text-sm">
                                    Cambiar Contraseña
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Delete Account -->
                    <div class="bg-red-500/10 rounded-xl p-4 border border-red-500/20">
                        <h3 class="text-lg font-semibold text-white mb-3">Eliminar Cuenta</h3>
                        <p class="text-slate-300 mb-4 text-sm">
                            Una vez que elimines tu cuenta, todos sus recursos y datos serán eliminados permanentemente. Antes de eliminar tu cuenta, descarga cualquier dato o información que desees conservar.
                        </p>

                        <button onclick="deleteModal.showModal()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition duration-200 shadow-lg hover:shadow-xl text-sm">
                            Eliminar Cuenta
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<dialog id="deleteModal" class="backdrop:bg-black/50 rounded-xl p-0 max-w-md w-full">
    <div class="bg-slate-800 rounded-xl p-6">
        <h3 class="text-xl font-semibold text-white mb-4">¿Estás seguro?</h3>
        <p class="text-slate-300 mb-6">
            Una vez que elimines tu cuenta, todos sus recursos y datos serán eliminados permanentemente. Por favor, ingresa tu contraseña para confirmar que deseas eliminar tu cuenta permanentemente.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="mb-4">
                <label for="password_delete" class="block text-sm font-medium text-slate-200 mb-2">Contraseña</label>
                <input id="password_delete" name="password" type="password" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                @error('password')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" onclick="deleteModal.close()" class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg transition duration-200">
                    Cancelar
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition duration-200">
                    Eliminar Cuenta
                </button>
            </div>
        </form>
    </div>
</dialog>

<!-- Verification Form -->
<form id="send-verification" method="post" action="{{ route('verification.send') }}" class="hidden">
    @csrf
</form>

<script>
const deleteModal = document.getElementById('deleteModal');
</script>
@endsection
