@extends('admin.layout')

@section('title', 'Auditoría')

@section('content')
    <div class="bg-white border rounded-xl p-6">
        <h1 class="text-2xl font-semibold">Auditoría</h1>
        <p class="text-sm text-slate-600 mt-2">Historial de acciones, visible solo para Super Admin.</p>
        <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
            <div class="max-h-[520px] overflow-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Fecha</th>
                            <th class="px-4 py-3 text-left font-semibold">Acción</th>
                            <th class="px-4 py-3 text-left font-semibold">Recurso</th>
                            <th class="px-4 py-3 text-left font-semibold">Usuario</th>
                            <th class="px-4 py-3 text-left font-semibold">Rol</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $log->created_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800">
                                    {{ $log->action }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ class_basename($log->model_type) }} #{{ $log->model_id ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $log->user?->name ?? 'Sistema' }}
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $role = $log->user?->role?->name;
                                        $roleLabel = $role === 'super_admin' ? 'Super Administrador' : ($role === 'admin' ? 'Administrador' : 'Usuario');
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $role === 'super_admin' ? 'bg-purple-100 text-purple-700' : ($role === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $roleLabel }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">Sin registros de auditoría.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
