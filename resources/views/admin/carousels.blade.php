@extends('admin.layout')

@section('title', 'Carruseles')

@section('content')
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Carruseles de portada</h1>
        <p class="mt-1 text-gray-600">Programa imágenes y videos que aparecerán en un modal en la página principal.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-semibold">Revisa los datos del formulario:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm md:p-7">
        <h2 class="text-xl font-bold text-gray-900">Crear carrusel</h2>
        <p class="mt-1 text-sm text-gray-600">Si la fecha de inicio es ahora o anterior, se mostrará en la portada al guardarlo.</p>

        <form method="POST" action="{{ route('admin.carousels.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            <div class="grid gap-5 md:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Nombre del carrusel</span>
                    <input name="name" value="{{ old('name') }}" required maxlength="255"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Ej. Celebración comunitaria">
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Fecha y hora de inicio (hora local)</span>
                    <input id="carousel-starts-at-local" type="datetime-local" name="starts_at_local" value="{{ old('starts_at_local', now()->format('Y-m-d\TH:i')) }}" required
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <input id="carousel-starts-at-utc" type="hidden" name="starts_at" value="{{ old('starts_at') }}" data-default-utc="{{ now()->toIso8601String() }}">
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Fecha y hora de finalización (opcional)</span>
                    <input id="carousel-ends-at-local" type="datetime-local" value="{{ old('ends_at_local') }}"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <input id="carousel-ends-at-utc" type="hidden" name="ends_at" value="{{ old('ends_at') }}">
                    <span class="mt-1 block text-xs text-gray-500">Al finalizar, dejará de mostrarse en la portada, pero seguirá guardado aquí.</span>
                </label>
            </div>

            <div>
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Imágenes y videos</h3>
                        <p class="text-xs text-gray-500">Las imágenes se optimizan a un máximo de 1600 px de ancho. Los GIF, PNG y WebP animados se conservan; si superan ese ancho, redúcelos antes de subirlos. Videos: MP4, WEBM u OGV, hasta 50 MB.</p>
                    </div>
                    <button type="button" id="add-carousel-item"
                        class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                        Agregar archivo
                    </button>
                </div>
                <div id="carousel-items" class="mt-3 space-y-3">
                    <div class="carousel-item-row grid gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4 md:grid-cols-[minmax(0,1fr)_180px_auto] md:items-end">
                        <label class="block">
                            <span class="mb-1 block text-xs font-medium text-gray-600">Archivo</span>
                            <input type="file" name="items[0][file]" accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/ogg" required
                                class="block w-full text-sm text-gray-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-blue-800 hover:file:bg-blue-200">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-medium text-gray-600">Duración en pantalla (segundos)</span>
                            <input type="number" name="items[0][duration_seconds]" value="8" min="1" max="300" required
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </label>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">Cada diapositiva avanza automáticamente al terminar su duración. Para video, el video se reproduce en silencio y se repite hasta el cambio.</p>
            </div>

            <button type="submit" class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">
                Guardar carrusel
            </button>
        </form>
    </section>

    <section class="space-y-4">
        <h2 class="text-xl font-bold text-gray-900">Carruseles guardados</h2>
        @forelse ($carousels as $carousel)
            @php
                $isScheduled = $carousel->starts_at->isFuture();
                $isExpired = $carousel->ends_at?->isPast() ?? false;
            @endphp
            <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-bold text-gray-900">{{ $carousel->name }}</h3>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $isExpired ? 'bg-gray-100 text-gray-600' : (!$carousel->is_active ? 'bg-gray-100 text-gray-600' : ($isScheduled ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800')) }}">
                                {{ $isExpired ? 'Finalizado · Guardado' : (!$carousel->is_active ? 'Deshabilitado' : ($isScheduled ? 'Programado' : 'Habilitado')) }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-gray-600">
                            Inicio: <time class="carousel-starts-at" datetime="{{ $carousel->starts_at->toIso8601String() }}">{{ $carousel->starts_at->format('d/m/Y H:i') }}</time>
                            @if ($carousel->ends_at)
                                · Fin: <time class="carousel-saved-ends-at" datetime="{{ $carousel->ends_at->toIso8601String() }}">{{ $carousel->ends_at->format('d/m/Y H:i') }}</time>
                            @endif
                            · {{ $carousel->items->count() }} archivo(s)
                        </p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <form method="POST" action="{{ route('admin.carousels.toggle', $carousel) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                {{ $carousel->is_active ? 'Deshabilitar' : 'Habilitar' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.carousels.destroy', $carousel) }}" onsubmit="return confirm('¿Eliminar este carrusel y todos sus archivos?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Eliminar</button>
                        </form>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.carousels.schedule', $carousel) }}" class="carousel-schedule-form mt-4 flex flex-wrap items-end gap-3 rounded-xl bg-gray-50 p-4">
                    @csrf
                    @method('PATCH')
                    <label class="block min-w-64 flex-1">
                        <span class="mb-1 block text-sm font-medium text-gray-700">Fecha y hora de finalización</span>
                        <input type="datetime-local" class="carousel-schedule-local w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ $carousel->ends_at?->format('Y-m-d\TH:i') }}">
                        <input type="hidden" name="ends_at" class="carousel-schedule-utc" value="{{ $carousel->ends_at?->toIso8601String() }}">
                    </label>
                    <button class="rounded-lg border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Guardar fecha de fin</button>
                    <p class="w-full text-xs text-gray-500">Si la dejas vacía, el carrusel no vencerá automáticamente. Al finalizar, permanecerá guardado y no se mostrará en la portada.</p>
                </form>
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($carousel->items as $item)
                        <div class="overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                            @if ($item->media_type === 'image')
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->file_path) }}" alt="{{ $item->original_name }}" width="{{ $item->width ?: 1200 }}" height="{{ $item->height ?: 800 }}" loading="lazy" decoding="async" class="h-28 w-full object-cover">
                            @else
                                <video src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->file_path) }}" class="h-28 w-full bg-gray-900 object-contain" muted preload="metadata"></video>
                            @endif
                            <div class="p-2">
                                <p class="truncate text-xs font-medium text-gray-700" title="{{ $item->original_name }}">{{ $item->original_name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->duration_seconds }} segundos · {{ $item->media_type === 'video' ? 'Video' : 'Imagen' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center text-sm text-gray-500">
                Todavía no hay carruseles. Crea el primero con el formulario.
            </div>
        @endforelse
    </section>
@endsection

@push('scripts')
    <script>
        const carouselItems = document.getElementById('carousel-items');
        const addCarouselItem = document.getElementById('add-carousel-item');
        let nextCarouselItemIndex = carouselItems.querySelectorAll('.carousel-item-row').length;
        const localStartInput = document.getElementById('carousel-starts-at-local');
        const utcStartInput = document.getElementById('carousel-starts-at-utc');
        const localEndInput = document.getElementById('carousel-ends-at-local');
        const utcEndInput = document.getElementById('carousel-ends-at-utc');
        const pad = (value) => String(value).padStart(2, '0');
        const formatLocalDate = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;

        if (localStartInput && utcStartInput) {
            const initialStart = new Date(utcStartInput.value || utcStartInput.dataset.defaultUtc);
            localStartInput.value = formatLocalDate(initialStart);
            localStartInput.form.addEventListener('submit', () => {
                utcStartInput.value = new Date(localStartInput.value).toISOString();
            });
        }

        if (localEndInput && utcEndInput && utcEndInput.value) {
            localEndInput.value = formatLocalDate(new Date(utcEndInput.value));
        }

        if (localEndInput && utcEndInput) {
            localEndInput.form.addEventListener('submit', () => {
                utcEndInput.value = localEndInput.value ? new Date(localEndInput.value).toISOString() : '';
            });
        }

        document.querySelectorAll('.carousel-starts-at').forEach((element) => {
            element.textContent = new Date(element.dateTime).toLocaleString();
        });

        document.querySelectorAll('.carousel-saved-ends-at').forEach((element) => {
            element.textContent = new Date(element.dateTime).toLocaleString();
        });

        document.querySelectorAll('.carousel-schedule-form').forEach((form) => {
            const localInput = form.querySelector('.carousel-schedule-local');
            const utcInput = form.querySelector('.carousel-schedule-utc');

            if (utcInput.value) {
                localInput.value = formatLocalDate(new Date(utcInput.value));
            }

            form.addEventListener('submit', () => {
                utcInput.value = localInput.value ? new Date(localInput.value).toISOString() : '';
            });
        });

        addCarouselItem?.addEventListener('click', () => {
            if (carouselItems.querySelectorAll('.carousel-item-row').length >= 20) {
                return;
            }
            const index = nextCarouselItemIndex++;

            carouselItems.insertAdjacentHTML('beforeend', `
                <div class="carousel-item-row grid gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4 md:grid-cols-[minmax(0,1fr)_180px_auto] md:items-end">
                    <label class="block">
                        <span class="mb-1 block text-xs font-medium text-gray-600">Archivo</span>
                        <input type="file" name="items[${index}][file]" accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/ogg" required
                            class="block w-full text-sm text-gray-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-blue-800 hover:file:bg-blue-200">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-medium text-gray-600">Duración en pantalla (segundos)</span>
                        <input type="number" name="items[${index}][duration_seconds]" value="8" min="1" max="300" required
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </label>
                    <button type="button" class="remove-carousel-item rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Quitar</button>
                </div>
            `);
        });

        carouselItems?.addEventListener('click', (event) => {
            const button = event.target.closest('.remove-carousel-item');
            if (button) {
                button.closest('.carousel-item-row').remove();
            }
        });
    </script>
@endpush
