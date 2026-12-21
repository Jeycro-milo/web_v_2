@extends('admin.layout')

@section('title', 'Directorio de contactos')

@section('content')
    <div class="rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold text-gray-900">Directorio de contactos</h1>
        <p class="mt-2 text-sm text-gray-600">Agrega o actualiza los funcionarios que aparecen en la página pública de Contactos. Los desactivados se conservan aquí y no se muestran al público.</p>

        @if (session('status'))
            <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form class="mt-6 grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.contacts.store') }}">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700" for="new-name">Nombre</label>
                <input id="new-name" class="w-full rounded-md border border-emerald-200 bg-white px-3 py-2" type="text" name="name" value="{{ old('name') }}" maxlength="160" required>
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700" for="new-position">Cargo</label>
                <input id="new-position" class="w-full rounded-md border border-emerald-200 bg-white px-3 py-2" type="text" name="position" value="{{ old('position') }}" maxlength="120" required>
                @error('position') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700" for="new-phone">Teléfono</label>
                <input id="new-phone" class="w-full rounded-md border border-emerald-200 bg-white px-3 py-2" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" required>
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700" for="new-sort-order">Orden de aparición</label>
                <input id="new-sort-order" class="w-full rounded-md border border-emerald-200 bg-white px-3 py-2" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="999" required>
                @error('sort_order') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700 md:col-span-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                Mostrar en la página pública
            </label>
            <button class="w-fit rounded-md bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800">Agregar contacto</button>
        </form>
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="font-semibold text-gray-900">Contactos registrados</h2>
        <div class="mt-4 grid gap-4">
            @forelse ($contacts as $contact)
                <form class="grid gap-4 rounded-lg border border-gray-200 p-4 md:grid-cols-2" method="POST" action="{{ route('admin.contacts.update', $contact) }}">
                    @csrf
                    @method('PUT')
                    <div class="md:col-span-2 flex items-center justify-between gap-3">
                        <h3 class="font-semibold text-gray-900">{{ $contact->name }}</h3>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $contact->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $contact->is_active ? 'Visible' : 'Oculto' }}
                        </span>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Nombre</label>
                        <input class="w-full rounded-md border border-gray-300 px-3 py-2" type="text" name="name" value="{{ $contact->name }}" maxlength="160" required>
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Cargo</label>
                        <input class="w-full rounded-md border border-gray-300 px-3 py-2" type="text" name="position" value="{{ $contact->position }}" maxlength="120" required>
                        @error('position') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Teléfono</label>
                        <input class="w-full rounded-md border border-gray-300 px-3 py-2" type="tel" name="phone" value="{{ $contact->phone }}" maxlength="40" required>
                        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Orden de aparición</label>
                        <input class="w-full rounded-md border border-gray-300 px-3 py-2" type="number" name="sort_order" value="{{ $contact->sort_order }}" min="0" max="999" required>
                        @error('sort_order') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700 md:col-span-2">
                        <input type="checkbox" name="is_active" value="1" @checked($contact->is_active)>
                        Mostrar en la página pública
                    </label>
                    <button class="w-fit rounded-md border border-emerald-700 px-4 py-2 font-semibold text-emerald-800 hover:bg-emerald-50">Guardar cambios</button>
                </form>
            @empty
                <p class="rounded-lg border border-dashed p-6 text-sm text-gray-500">Aún no hay contactos registrados.</p>
            @endforelse
        </div>
    </div>
@endsection
