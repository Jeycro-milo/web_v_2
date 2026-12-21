@extends('admin.layout')

@section('title', 'Panel')

@section('content')
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Panel de Control</h1>
        <p class="text-gray-600 mt-1">Bienvenido al sistema de administración</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="rounded-xl shadow-sm border border-blue-200 bg-gradient-to-br from-blue-100 via-blue-50 to-white p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="p-3 rounded-lg bg-blue-600 text-white shadow-sm">U</div>
                <span class="text-sm font-semibold text-green-600">+12%</span>
            </div>
            <div class="mt-4">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['users'] ?? 0 }}</p>
                <p class="text-sm text-gray-600 mt-1">Usuarios activos</p>
            </div>
        </div>
        <div class="rounded-xl shadow-sm border border-emerald-200 bg-gradient-to-br from-emerald-100 via-emerald-50 to-white p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="p-3 rounded-lg bg-emerald-600 text-white shadow-sm">D</div>
                <span class="text-sm font-semibold text-green-600">+8%</span>
            </div>
            <div class="mt-4">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['documents'] ?? 0 }}</p>
                <p class="text-sm text-gray-600 mt-1">Documentos</p>
            </div>
        </div>
        <div class="rounded-xl shadow-sm border border-purple-200 bg-gradient-to-br from-purple-100 via-purple-50 to-white p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="p-3 rounded-lg bg-purple-600 text-white shadow-sm">E</div>
                <span class="text-sm font-semibold text-green-600">+3</span>
            </div>
            <div class="mt-4">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['events'] ?? 0 }}</p>
                <p class="text-sm text-gray-600 mt-1">Eventos próximos</p>
            </div>
        </div>
        <div class="rounded-xl shadow-sm border border-orange-200 bg-gradient-to-br from-orange-100 via-orange-50 to-white p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="p-3 rounded-lg bg-orange-600 text-white shadow-sm">P</div>
                <span class="text-sm font-semibold text-red-600">-5</span>
            </div>
            <div class="mt-4">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['pqrs'] ?? 0 }}</p>
                <p class="text-sm text-gray-600 mt-1">PQRS pendientes</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-xl shadow-sm border border-indigo-100 bg-gradient-to-br from-indigo-50 via-white to-white p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Actividades Recientes</h2>
            <div class="space-y-3">
                @forelse ($recentLogs ?? [] as $log)
                    @php
                        $action = $log->action ?? 'system.event';
                        $color = str_contains($action, 'deleted') ? 'bg-red-500' : (str_contains($action, 'updated') ? 'bg-amber-500' : 'bg-emerald-500');
                        $userName = $log->user?->name ?? 'Sistema';
                        $modelName = class_basename($log->model_type ?? 'system');
                        
                        // Traducciones de acciones
                        $actionLabels = [
                            'user.created' => 'Usuario Creado',
                            'user.updated' => 'Usuario Actualizado',
                            'user.deleted' => 'Usuario Eliminado',
                            'document.created' => 'Documento Creado',
                            'document.updated' => 'Documento Actualizado',
                            'document.deleted' => 'Documento Eliminado',
                            'event.created' => 'Evento Creado',
                            'event.updated' => 'Evento Actualizado',
                            'event.deleted' => 'Evento Eliminado',
                            'image.created' => 'Imagen Cargada',
                            'image.updated' => 'Imagen Actualizada',
                            'image.deleted' => 'Imagen Eliminada',
                            'pqrs.created' => 'PQRS Creado',
                            'pqrs.updated' => 'PQRS Actualizado',
                            'pqrs.deleted' => 'PQRS Eliminado',
                            'cultural-info.created' => 'Información Cultural Creada',
                            'cultural-info.updated' => 'Información Cultural Actualizada',
                            'cultural-info.deleted' => 'Información Cultural Eliminada',
                        ];
                        
                        $displayAction = $actionLabels[$action] ?? $action;
                    @endphp
                    <div class="flex items-start gap-3 p-3 rounded-lg hover:bg-indigo-50/60 transition-colors">
                        <div class="mt-1 w-2 h-2 rounded-full {{ $color }}"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $displayAction }}</p>
                            <p class="text-sm text-gray-600">{{ $userName }} · {{ $modelName }} #{{ $log->model_id ?? '-' }}</p>
                        </div>
                        <span class="text-xs text-gray-500 whitespace-nowrap">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="text-sm text-gray-500">Sin actividad reciente.</div>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl shadow-sm border border-rose-100 bg-gradient-to-br from-rose-50 via-white to-white p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Acceso rápido</h2>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('admin.document-categories') }}" class="flex items-center gap-3 p-4 rounded-lg border border-rose-100 bg-white/70 hover:border-rose-300 hover:bg-rose-50 transition-all">
                    <span class="text-sm font-medium text-gray-700">Categorías</span>
                </a>
                <a href="{{ route('admin.documents') }}" class="flex items-center gap-3 p-4 rounded-lg border border-rose-100 bg-white/70 hover:border-rose-300 hover:bg-rose-50 transition-all">
                    <span class="text-sm font-medium text-gray-700">Documentos</span>
                </a>
                <a href="{{ route('admin.events') }}" class="flex items-center gap-3 p-4 rounded-lg border border-rose-100 bg-white/70 hover:border-rose-300 hover:bg-rose-50 transition-all">
                    <span class="text-sm font-medium text-gray-700">Eventos</span>
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 p-4 rounded-lg border border-rose-100 bg-white/70 hover:border-rose-300 hover:bg-rose-50 transition-all">
                    <span class="text-sm font-medium text-gray-700">Contactos</span>
                </a>
                <a href="{{ route('admin.project-albums.index') }}" class="flex items-center gap-3 p-4 rounded-lg border border-rose-100 bg-white/70 hover:border-rose-300 hover:bg-rose-50 transition-all">
                    <span class="text-sm font-medium text-gray-700">Autoridades y comunidad</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 p-4 rounded-lg border border-rose-100 bg-white/70 hover:border-rose-300 hover:bg-rose-50 transition-all">
                    <span class="text-sm font-medium text-gray-700">Usuarios</span>
                </a>
            </div>
        </div>
    </div>
@endsection
