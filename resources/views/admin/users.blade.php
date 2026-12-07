@extends('admin.layout')

@section('title', 'Gestión de Usuarios')

@section('content')
    <div class="bg-white border rounded-2xl p-6 shadow-sm mb-6">
        <h1 class="text-2xl font-semibold">Gestión de Usuarios</h1>
        <p class="text-sm text-slate-600 mt-2">Solo Super Admin puede generar códigos de activación para nuevos usuarios. El Super Admin controla quién accede al sistema.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="text-green-800 font-mono text-sm">{{ session('success') }}</div>
        </div>
    @endif

    <!-- USUARIOS PENDIENTES (Sin registrar aún) -->
    @if ($pendingUsers->count() > 0)
        <div class="mb-8">
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6 mb-4">
                <h2 class="text-xl font-semibold text-red-900 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v2h8v-2zM2 15a4 4 0 008 0v2H2v-2z" clip-rule="evenodd"></path>
                    </svg>
                    Registros Pendientes ({{ $pendingUsers->count() }})
                </h2>
                <p class="text-red-800 text-sm mt-2">
                    <strong>⚠️ IMPORTANTE:</strong> Estos usuarios se han registrado pero AÚN NO existen en la base de datos. Solo aparecerán como usuarios cuando activen su cuenta con el código.
                </p>
            </div>

            <div class="space-y-4">
                @foreach ($pendingUsers as $pending)
                    <div class="bg-white border-2 border-red-200 rounded-2xl overflow-hidden shadow-sm">
                        <div class="p-5 bg-gradient-to-r from-red-50 to-white">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">


                                
                                    <div class="h-12 w-12 rounded-full bg-red-400 text-white flex items-center justify-center font-semibold text-lg">
                                        {{ strtoupper(substr($pending->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-lg">{{ $pending->name }}</div>
                                        <div class="text-sm text-slate-500">{{ $pending->email }}</div>
                                        <div class="text-xs mt-1">
                                            <span class="inline-block px-2 py-1 bg-red-100 text-red-800 rounded">
                                                ❌ No registrado (pendiente)
                                            </span>
                                            <span class="inline-block ml-2 px-2 py-1 bg-orange-100 text-orange-800 rounded text-xs">
                                                Expira: {{ $pending->expires_at ? $pending->expires_at->format('d/m/Y') : 'N/A' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 border-t">
                            @if ($pending->activation_code)
                                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded">
                                    <div class="text-sm text-green-800">
                                        <strong>Código de activación:</strong>
                                    </div>
                                    <div class="text-2xl font-mono font-bold text-green-600 mt-2 tracking-wider">
                                        {{ $pending->activation_code }}
                                    </div>
                                    <p class="text-xs text-green-700 mt-2">
                                        El usuario usará este código para crear su cuenta.
                                    </p>
                                </div>
                            @else
                                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded">
                                    <p class="text-sm text-red-800">
                                        ⚠️ Sin código asignado. El usuario no puede activarse.
                                    </p>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.pending-users.generate-code', $pending->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-md bg-red-500 text-white text-sm font-medium hover:bg-red-600">
                                    {{ $pending->activation_code ? '🔄 Regenerar código' : '✨ Generar código' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- USUARIOS ACTIVOS (Gestión de roles y permisos) -->
    <div>
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-4">
            <h2 class="text-xl font-semibold text-blue-900 flex items-center gap-2">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 12a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                </svg>
                Usuarios Activos ({{ $activeUsers->total() }})
            </h2>
            <p class="text-blue-800 text-sm mt-2">Gestiona roles y permisos de usuarios activos.</p>
        </div>

        <div class="space-y-4">
            @forelse ($activeUsers as $user)
                <div class="bg-white border rounded-2xl overflow-hidden shadow-sm">
                    <!-- Header del usuario -->
                    <div class="p-5 border-b bg-gradient-to-r from-slate-50 to-white">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">


                            @if(auth()->user()->role->name === 'super_admin')
    <a href="{{ route('admin.users.edit', $user->id) }}"
       class="px-3 py-1 text-xs bg-gray-900 text-white rounded-lg hover:bg-gray-700">
        ✏️ Editar
    </a>
@endif



                                <div class="h-12 w-12 rounded-full bg-slate-900 text-white flex items-center justify-center font-semibold text-lg">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-lg">{{ $user->name }}</div>
                                    <div class="text-sm text-slate-500">{{ $user->email }}</div>
                                    <div class="text-xs mt-1">
                                        @if ($user->role)
                                            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded">
                                                {{ ucfirst(str_replace('_', ' ', $user->role->name)) }}
                                            </span>
                                        @else
                                            <span class="inline-block px-2 py-1 bg-gray-100 text-gray-800 rounded">
                                                Sin rol
                                            </span>
                                        @endif
                                        
                                        @if ($user->is_active)
                                            <span class="inline-block ml-2 px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                                ✓ Activo
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Asignación de rol -->
                    <form class="p-5 border-b" method="POST" action="{{ route('admin.users.update', $user->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="grid md:grid-cols-3 gap-3 items-end">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Asignar Rol</label>
                                <select class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" name="role_id" required>
                                    <option value="">-- Seleccionar rol --</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>
                                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                                Guardar rol
                            </button>
                        </div>
                    </form>

                    <!-- Permisos individuales -->
                    <form class="p-5 border-t" method="POST" action="{{ route('admin.users.permissions.update', $user->id) }}">
                        @csrf
                        @method('PUT')
                        <h3 class="font-semibold text-sm mb-3">Permisos</h3>
                        <p class="text-xs text-gray-600 mb-3">Asigna permisos específicos a este usuario.</p>
                        <div class="grid md:grid-cols-2 gap-2 mb-4">
                            @foreach ($roles->flatMap->permissions->unique('id') as $permission)
                                <label class="flex items-center gap-2 p-2 bg-gray-50 rounded text-sm hover:bg-gray-100 cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                           @checked($user->permissions->contains($permission->id))
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-gray-700">
                                        @if ($permission->description)
                                            {{ $permission->description }}
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-md bg-green-600 text-white text-sm font-medium hover:bg-green-700">
                            Guardar permisos
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white border rounded-xl p-6 text-center text-slate-500">
                    <svg class="w-12 h-12 mx-auto mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20h12a6 6 0 00-6-6 6 6 0 00-6 6z"></path>
                    </svg>
                    No hay usuarios activos.
                </div>
            @endforelse
        </div>

        @if ($activeUsers->hasPages())
            <div class="mt-6">
                {{ $activeUsers->links() }}
            </div>
        @endif
    </div>

    <!-- Información del sistema -->
    <div class="mt-8 bg-slate-50 border rounded-xl p-4">
        <h3 class="font-semibold text-sm text-slate-900 mb-3">📋 Sistema de Activación</h3>
        <ul class="text-sm text-slate-700 space-y-2">
            <li>✓ Los nuevos usuarios se registran pero quedan <strong>inactivos</strong></li>
            <li>✓ El <strong>Super Admin</strong> genera un código único para cada usuario</li>
            <li>✓ El usuario usa el código para <strong>activar su cuenta</strong></li>
            <li>✓ Sin código correcto, el usuario <strong>no puede acceder</strong></li>
            <li>✓ Solo Super Admin puede generar y regenerar códigos</li>
        </ul>
    </div>
@endsection

