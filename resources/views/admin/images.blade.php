@extends('admin.layout')

@section('title', 'Imágenes')

@section('content')
    <div class="rounded-xl shadow-sm border border-amber-100 bg-gradient-to-br from-amber-50 via-white to-white p-6">
        <h1 class="text-2xl font-semibold text-gray-900">Galería de imágenes</h1>
        <p class="text-sm text-gray-600 mt-2">Las imágenes se optimizan y se limitan a 1600 px de ancho. Los formatos animados se conservan; reduce su ancho a 1600 px o menos antes de subirlos.</p>
        <p class="text-sm text-gray-600 mt-2">Sube imágenes y asócialas a eventos. Los archivos se optimizan y se nombran con el título del evento.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 text-red-700 px-4 py-3 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="mt-6 grid gap-4" method="POST" action="{{ route('images.store') }}" enctype="multipart/form-data">
            @csrf
            <select class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" name="event_id">
                <option value="">Evento (opcional)</option>
                @foreach ($events as $event)
                    <option value="{{ $event->id }}">{{ $event->title }}</option>
                @endforeach
            </select>
            <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="date" name="published_at">
            <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="text" name="title" placeholder="Título" required>
            <label class="grid gap-1 text-sm text-gray-700">
                <span>Texto alternativo (opcional)</span>
                <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="text" name="alt_text" maxlength="255" value="{{ old('alt_text') }}" placeholder="Si lo dejas vacío, se usará el título del evento">
            </label>
            <textarea class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" name="description" rows="3" placeholder="Descripción"></textarea>
            <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="file" name="file" accept="image/*" required>
            <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="file" name="file_2" accept="image/*">
            <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="file" name="file_3" accept="image/*">
            <button class="px-4 py-2 rounded-md bg-amber-600 text-white hover:bg-amber-700">Subir imagen</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="font-semibold text-gray-900">Últimas imágenes</h2>
        <div class="mt-4 grid md:grid-cols-3 gap-4">
            @forelse ($images as $image)
                <div class="border rounded-lg overflow-hidden">
                    <div class="aspect-video bg-gray-100">
                        <img src="{{ \App\Helpers\ImageHelper::url($image->file_path) }}" alt="{{ $image->title }}" class="w-full h-full object-cover">
                    </div>
                    </div>
                    <div class="p-3 text-sm space-y-3">
                        <div>
                            <div class="text-gray-500">{{ $image->created_at?->format('d/m/Y') }}</div>
                            <div class="font-semibold text-gray-900">{{ $image->title }}</div>
                        </div>
                        @if($image->file_path_2 || $image->file_path_3)
                            <div class="flex gap-2">
                                @if($image->file_path_2)
                                    <img src="{{ \App\Helpers\ImageHelper::url($image->file_path_2) }}" alt="{{ $image->title }}" class="h-12 w-16 object-cover rounded-md border">
                                @endif
                                @if($image->file_path_3)
                                    <img src="{{ \App\Helpers\ImageHelper::url($image->file_path_3) }}" alt="{{ $image->title }}" class="h-12 w-16 object-cover rounded-md border">
                                @endif
                            </div>
                        @endif
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                class="image-edit px-3 py-1.5 rounded-md border hover:bg-gray-50"
                                data-action="{{ route('images.update', $image->id) }}"
                                data-title="{{ $image->title }}"
                                data-alt-text="{{ $image->alt_text }}"
                                data-description="{{ $image->description }}"
                                data-event="{{ $image->event_id }}"
                                data-date="{{ $image->published_at }}"
                            >
                                Modificar
                            </button>
                            <form method="POST" action="{{ route('images.destroy', $image->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1.5 rounded-md bg-red-600 text-white">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-dashed p-6 text-sm text-gray-500">Sin imágenes.</div>
            @endforelse
        </div>
    </div>

    <div id="image-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/60">
        <div class="bg-white rounded-2xl w-full max-w-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Modificar imagen</h3>
                <button id="image-modal-close" class="text-slate-500 hover:text-slate-800">✕</button>
            </div>
            <form id="image-modal-form" class="grid gap-3" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <select class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" name="event_id" id="modal-event">
                    <option value="">Evento (opcional)</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                    @endforeach
                </select>
                <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="date" name="published_at" id="modal-date">
                <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="text" name="title" id="modal-title" required>
                <label class="grid gap-1 text-sm text-gray-700">
                    <span>Texto alternativo</span>
                    <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="text" name="alt_text" id="modal-alt-text" maxlength="255">
                </label>
                <textarea class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" name="description" rows="2" id="modal-description"></textarea>
                <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="file" name="file" accept="image/*">
                <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="file" name="file_2" accept="image/*">
                <input class="border border-amber-200 rounded-md px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400" type="file" name="file_3" accept="image/*">
                <div class="flex justify-end gap-2">
                    <button type="button" id="image-modal-cancel" class="px-3 py-1.5 rounded-md border">Cancelar</button>
                    <button class="px-3 py-1.5 rounded-md bg-amber-600 text-white">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('image-modal');
        const form = document.getElementById('image-modal-form');
        const titleInput = document.getElementById('modal-title');
        const altTextInput = document.getElementById('modal-alt-text');
        const descInput = document.getElementById('modal-description');
        const dateInput = document.getElementById('modal-date');
        const eventSelect = document.getElementById('modal-event');

        document.querySelectorAll('.image-edit').forEach((button) => {
            button.addEventListener('click', () => {
                form.action = button.dataset.action;
                titleInput.value = button.dataset.title || '';
                altTextInput.value = button.dataset.altText || '';
                descInput.value = button.dataset.description || '';
                dateInput.value = button.dataset.date || '';
                eventSelect.value = button.dataset.event || '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.getElementById('image-modal-close').addEventListener('click', closeModal);
        document.getElementById('image-modal-cancel').addEventListener('click', closeModal);
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
@endsection
