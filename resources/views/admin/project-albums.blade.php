@extends('admin.layout')

@section('title', 'Álbumes de autoridades y comunidad')

@push('head')
    <style>[x-cloak] { display: none !important; }</style>
@endpush

@section('content')
    <main
        x-data="{
            showPreview: false,
            layout: @js(old('layout', 'editorial')),
            year: @js((string) old('year', '')),
            governorName: @js(old('governor_name', '')),
            governorDescription: @js(old('governor_description', '')),
            corporationDescription: @js(old('corporation_description', '')),
            guardDescription: @js(old('guard_description', '')),
            cover: '{{ \Illuminate\Support\Facades\Storage::disk('public')->url('images/gobernador.jpeg') }}',
            governorPhotos: [],
            corporationPhotos: [],
            guardPhotos: [],
            sampleCover: true,
            previewYear() { return this.year.trim() || '2026'; },
            previewName() { return this.governorName.trim() || 'Jeisson Chalpartar'; },
            previewDescription() { return this.governorDescription.trim() || 'Lideramos con responsabilidad, identidad y compromiso hacia nuestra comunidad.'; },
            previewCorporation() { return this.corporationDescription.trim() || 'Fortalecemos nuestras raíces ancestrales, promoviendo el respeto, la identidad cultural y el desarrollo integral de nuestra comunidad.'; },
            previewGuard() { return this.guardDescription.trim() || 'Protección, autonomía y defensa del territorio.'; },
            previewBadge() {
                return this.sampleCover ? `Foto ilustrativa · periodo ${this.previewYear()}` : 'Vista previa con tus fotos';
            },
            layoutTitle() {
                return {
                    editorial: 'Diseño original de Proyectos',
                    institutional: 'Portada institucional',
                    gallery: 'Memoria en imágenes'
                }[this.layout];
            },
            updateCover(event) {
                const file = event.target.files[0];
                if (!file) return;
                if (!this.sampleCover && this.cover.startsWith('blob:')) URL.revokeObjectURL(this.cover);
                this.cover = URL.createObjectURL(file);
                this.sampleCover = false;
            },
            updateGallery(event, section) {
                this[section].filter(url => url.startsWith('blob:')).forEach(url => URL.revokeObjectURL(url));
                const files = Array.from(event.target.files || []);
                this[section] = files.map(file => URL.createObjectURL(file));
            }
        }"
        @keydown.escape.window="showPreview = false"
    >
        <div class="rounded-xl border border-amber-100 bg-gradient-to-br from-amber-50 via-white to-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-gray-900">Administrar autoridades por periodo</h1>
            <p class="mt-2 text-sm leading-6 text-gray-600">Registra con anticipación el próximo gobernador, la Corporación y la Guardia Indígena. Seguirán ocultos hasta la fecha de inicio; en ese momento aparecerán como las autoridades vigentes y el periodo anterior pasará automáticamente a la memoria histórica. Los periodos guardados se pueden editar o eliminar.</p>
            <p class="mt-2 text-xs leading-5 text-gray-500">Las fotos se comprimen y se limitan a 1600 px de ancho. Las imágenes animadas se conservan; si superan ese ancho, redúcelas antes de subirlas.</p>

            @if (session('status'))
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</div>
            @endif
            @if (session('warning'))
                <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="alert">{{ session('warning') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="mt-7 rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-gray-900">Programar cambio de autoridades</h2>
                <form class="mt-5 grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.project-albums.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="new-album-year" class="mb-1 block text-sm font-medium text-gray-700">Año o periodo</label>
                        <input id="new-album-year" type="number" name="year" x-model="year" min="1900" max="2200" value="{{ old('year') }}" class="w-full rounded-md border border-amber-200 px-3 py-2" required>
                    </div>
                    <div>
                        <label for="new-album-starts-at" class="mb-1 block text-sm font-medium text-gray-700">Fecha y hora de inicio del periodo</label>
                        <input id="new-album-starts-at" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="w-full rounded-md border border-amber-200 px-3 py-2" required>
                        <p class="mt-1 text-xs text-gray-500">Hasta esta fecha se mostrarán las autoridades actuales. Al llegar, el cambio se aplica automáticamente.</p>
                    </div>
                    <div>
                        <label for="new-governor-name" class="mb-1 block text-sm font-medium text-gray-700">Nombre del gobernador</label>
                        <input id="new-governor-name" type="text" name="governor_name" x-model="governorName" value="{{ old('governor_name') }}" maxlength="160" class="w-full rounded-md border border-amber-200 px-3 py-2" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="new-governor-photo" class="mb-1 block text-sm font-medium text-gray-700">Foto del gobernador · portada del álbum</label>
                        <input id="new-governor-photo" type="file" name="governor_photo" accept="image/*" @change="updateCover($event)" class="w-full rounded-md border border-amber-200 px-3 py-2" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="new-governor-photos" class="mb-1 block text-sm font-medium text-gray-700">Foto adicional del gobernador (máximo 1; 2 fotos contando la portada)</label>
                        <input id="new-governor-photos" type="file" name="governor_images[]" accept="image/*" multiple @change="updateGallery($event, 'governorPhotos')" class="w-full rounded-md border border-amber-200 px-3 py-2">
                    </div>
                    <div class="md:col-span-2">
                        <label for="new-governor-description" class="mb-1 block text-sm font-medium text-gray-700">Reseña del gobernador</label>
                        <textarea id="new-governor-description" name="governor_description" x-model="governorDescription" rows="3" class="w-full rounded-md border border-amber-200 px-3 py-2">{{ old('governor_description') }}</textarea>
                    </div>
                    <div>
                        <label for="new-corporation-description" class="mb-1 block text-sm font-medium text-gray-700">Descripción de la Corporación</label>
                        <textarea id="new-corporation-description" name="corporation_description" x-model="corporationDescription" rows="3" class="w-full rounded-md border border-amber-200 px-3 py-2">{{ old('corporation_description') }}</textarea>
                    </div>
                    <div>
                        <label for="new-guard-description" class="mb-1 block text-sm font-medium text-gray-700">Descripción de la Guardia Indígena</label>
                        <textarea id="new-guard-description" name="guard_description" x-model="guardDescription" rows="3" class="w-full rounded-md border border-amber-200 px-3 py-2">{{ old('guard_description') }}</textarea>
                    </div>
                    <div>
                        <label for="new-corporation-photos" class="mb-1 block text-sm font-medium text-gray-700">Fotos de la Corporación (máximo 3)</label>
                        <input id="new-corporation-photos" type="file" name="corporation_images[]" accept="image/*" multiple @change="updateGallery($event, 'corporationPhotos')" class="w-full rounded-md border border-amber-200 px-3 py-2">
                    </div>
                    <div>
                        <label for="new-guard-photos" class="mb-1 block text-sm font-medium text-gray-700">Fotos de la Guardia Indígena (máximo 3)</label>
                        <input id="new-guard-photos" type="file" name="guard_images[]" accept="image/*" multiple @change="updateGallery($event, 'guardPhotos')" class="w-full rounded-md border border-amber-200 px-3 py-2">
                    </div>
                    <fieldset class="md:col-span-2">
                        <legend class="mb-2 text-sm font-medium text-gray-700">Diseño de la memoria del periodo</legend>
                        <div class="grid gap-3 md:grid-cols-3">
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-amber-200 p-3" :class="layout === 'editorial' ? 'bg-amber-50 ring-2 ring-amber-700' : 'bg-white'">
                                <input type="radio" name="layout" value="editorial" x-model="layout" class="accent-amber-700">
                                <span class="text-sm font-semibold">Diseño original de Proyectos</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-amber-200 p-3" :class="layout === 'institutional' ? 'bg-amber-50 ring-2 ring-amber-700' : 'bg-white'">
                                <input type="radio" name="layout" value="institutional" x-model="layout" class="accent-amber-700">
                                <span class="text-sm font-semibold">Portada institucional</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-amber-200 p-3" :class="layout === 'gallery' ? 'bg-amber-50 ring-2 ring-amber-700' : 'bg-white'">
                                <input type="radio" name="layout" value="gallery" x-model="layout" class="accent-amber-700">
                                <span class="text-sm font-semibold">Memoria en imágenes</span>
                            </label>
                        </div>
                    </fieldset>
                    <div class="flex flex-wrap gap-3 md:col-span-2">
                        <button type="button" @click="showPreview = true" class="rounded-md border border-amber-700 px-4 py-2 font-semibold text-amber-900 hover:bg-amber-50">Ver ejemplo en modal</button>
                        <button class="rounded-md bg-amber-700 px-4 py-2 font-semibold text-white hover:bg-amber-800">Guardar cambio programado</button>
                    </div>
                </form>
            </section>
        </div>

        <section class="mt-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="font-semibold text-gray-900">Cambios programados y memorias</h2>
            <div class="mt-4 grid gap-4">
                @forelse ($albums as $album)
                    <details class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                        <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 bg-gray-50 px-4 py-4">
                            <span>
                                <span class="block font-semibold text-gray-900">{{ $album->year }} · {{ $album->governor_name }}</span>
                                <span class="mt-1 block text-xs text-gray-600">
                                    @if ($album->is_scheduled)
                                        Pendiente hasta {{ $album->starts_at->setTimezone('America/Bogota')->format('d/m/Y H:i') }}
                                    @elseif ($album->is_current)
                                        Periodo vigente
                                    @else
                                        Álbum publicado
                                    @endif
                                    · Diseño {{ $album->layout }}
                                </span>
                            </span>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $album->is_scheduled ? 'bg-sky-100 text-sky-800' : ($album->is_current ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700') }}">{{ $album->is_scheduled ? 'Pendiente' : ($album->is_current ? 'Vigente' : 'Publicado') }}</span>
                        </summary>
                        <form class="grid gap-4 border-t border-gray-200 p-4 md:grid-cols-2" method="POST" action="{{ route('admin.project-albums.update', $album) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Periodo</label>
                                <input type="number" name="year" min="1900" max="2200" value="{{ $album->year }}" class="w-full rounded-md border border-gray-300 px-3 py-2" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Fecha y hora de inicio</label>
                                <input type="datetime-local" name="starts_at" value="{{ $album->starts_at?->setTimezone('America/Bogota')->format('Y-m-d\TH:i') }}" class="w-full rounded-md border border-gray-300 px-3 py-2" required>
                                <p class="mt-1 text-xs text-gray-500">El cambio público se realiza automáticamente en este momento.</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Gobernador</label>
                                <input type="text" name="governor_name" value="{{ $album->governor_name }}" maxlength="160" class="w-full rounded-md border border-gray-300 px-3 py-2" required>
                            </div>
                            <div class="md:col-span-2">
                                <p class="mb-2 text-sm font-medium text-gray-700">Portada actual</p>
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($album->governor_photo) }}" alt="Portada del periodo {{ $album->year }}" class="h-36 w-56 rounded-lg object-cover">
                                <label class="mb-1 mt-3 block text-sm font-medium text-gray-700">Cambiar foto de portada (opcional)</label>
                                <input type="file" name="governor_photo" accept="image/*" class="w-full rounded-md border border-gray-300 px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Reemplazar foto adicional del gobernador (máximo 1; vacío conserva la actual)</label>
                                <input type="file" name="governor_images[]" accept="image/*" multiple class="w-full rounded-md border border-gray-300 px-3 py-2">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700">Reseña del gobernador</label>
                                <textarea name="governor_description" rows="3" class="w-full rounded-md border border-gray-300 px-3 py-2">{{ $album->governor_description }}</textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Descripción de la Corporación</label>
                                <textarea name="corporation_description" rows="3" class="w-full rounded-md border border-gray-300 px-3 py-2">{{ $album->corporation_description }}</textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Descripción de la Guardia Indígena</label>
                                <textarea name="guard_description" rows="3" class="w-full rounded-md border border-gray-300 px-3 py-2">{{ $album->guard_description }}</textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Reemplazar fotos de la Corporación (máximo 3; vacío conserva las actuales)</label>
                                <input type="file" name="corporation_images[]" accept="image/*" multiple class="w-full rounded-md border border-gray-300 px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Reemplazar fotos de la Guardia Indígena (máximo 3; vacío conserva las actuales)</label>
                                <input type="file" name="guard_images[]" accept="image/*" multiple class="w-full rounded-md border border-gray-300 px-3 py-2">
                            </div>
                            @if ($album->images->isNotEmpty())
                                <fieldset class="grid gap-3 sm:grid-cols-2 md:col-span-2">
                                    <legend class="mb-1 text-sm font-semibold text-gray-700">Fotos actuales · marca las que quieras retirar. Al reemplazar una sección, se sustituyen todas sus fotos.</legend>
                                    @foreach ($album->images as $image)
                                        <label class="flex items-start gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text }}" class="h-28 w-32 shrink-0 rounded-lg object-cover">
                                            <span class="min-w-0">
                                                <span class="block text-xs font-semibold uppercase text-gray-500">{{ match ($image->section) { 'gobernador' => 'Gobernador', 'corporation' => 'Corporación', default => 'Guardia Indígena' } }}</span>
                                                <span class="mt-2 flex items-center gap-2 text-sm font-semibold text-red-700">
                                                    <input type="checkbox" name="remove_images[]" value="{{ $image->id }}" class="rounded border-red-300 text-red-700 focus:ring-red-600">
                                                    Retirar esta foto
                                                </span>
                                            </span>
                                        </label>
                                    @endforeach
                                </fieldset>
                            @endif
                            <div class="grid gap-3 md:col-span-2 md:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Diseño</label>
                                    <select name="layout" class="w-full rounded-md border border-gray-300 px-3 py-2">
                                        <option value="editorial" @selected($album->layout === 'editorial')>Diseño original de Proyectos</option>
                                        <option value="institutional" @selected($album->layout === 'institutional')>Portada institucional</option>
                                        <option value="gallery" @selected($album->layout === 'gallery')>Memoria en imágenes</option>
                                    </select>
                                </div>
                            </div>
                            <button class="w-fit rounded-md bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800 md:col-span-2">Guardar cambios</button>
                        </form>
                        <form class="border-t border-gray-200 p-4 text-right" method="POST" action="{{ route('admin.project-albums.destroy', $album) }}" onsubmit="return confirm('¿Eliminar el álbum {{ $album->year }} y sus fotos cargadas? Esta acción no se puede deshacer.');">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50">Eliminar álbum</button>
                        </form>
                    </details>
                @empty
                    <p class="rounded-lg border border-dashed p-6 text-sm text-gray-500">Aún no hay álbumes guardados.</p>
                @endforelse
            </div>
        </section>

        <div
            x-show="showPreview"
            x-cloak
            x-transition.opacity
            @click.self="showPreview = false"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-3 backdrop-blur-sm sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="album-preview-title"
        >
            <section class="max-h-[92vh] w-full max-w-5xl overflow-y-auto rounded-2xl bg-amber-50 shadow-2xl">
                <header class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-amber-200 bg-white/95 px-5 py-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-800" x-text="previewBadge()"></p>
                        <h2 id="album-preview-title" class="mt-1 text-xl font-black text-slate-900">Álbum <span x-text="previewYear()"></span> · <span x-text="layoutTitle()"></span></h2>
                    </div>
                    <button type="button" @click="showPreview = false" aria-label="Cerrar vista previa" class="flex size-10 items-center justify-center rounded-full border border-amber-200 text-xl text-amber-900">×</button>
                </header>
                <div class="p-4 sm:p-7">
                    <template x-if="layout === 'editorial'">
                        <div class="space-y-5">
                            <section class="grid overflow-hidden rounded-3xl border border-amber-200 bg-white shadow-sm md:grid-cols-2">
                                <img :src="cover" :alt="previewName()" class="h-full min-h-64 w-full object-cover md:min-h-[330px]">
                                <div class="flex flex-col justify-center p-6"><p class="text-xs font-bold uppercase tracking-widest text-amber-800">Gobernador · <span x-text="previewYear()"></span></p><h3 class="mt-3 text-3xl font-black text-slate-900" x-text="previewName()"></h3><p class="mt-4 text-sm leading-7 text-slate-700" x-text="previewDescription()"></p><template x-if="governorPhotos.length"><div class="mt-4 grid grid-cols-2 gap-2"><template x-for="(photo, index) in governorPhotos" :key="photo"><img :src="photo" :alt="`Foto adicional ${index + 1} del gobernador`" class="h-24 w-full rounded-lg object-cover"></template></div></template></div>
                            </section>
                            <section class="grid gap-5 md:grid-cols-2">
                                <template x-if="corporationPhotos.length"><article class="grid overflow-hidden rounded-2xl border border-amber-200 bg-white md:grid-cols-[1fr_1.2fr]"><div class="p-4"><h3 class="text-xl font-black">Honorable Corporación</h3><p class="mt-2 text-sm leading-6 text-slate-700" x-text="previewCorporation()"></p></div><div class="grid grid-cols-2 gap-2 p-3"><template x-for="(photo, index) in corporationPhotos" :key="photo"><img :src="photo" :alt="`Fotografía ${index + 1} de la Corporación`" class="h-28 w-full rounded-lg object-cover"></template></div></article></template>
                                <template x-if="guardPhotos.length"><article class="overflow-hidden rounded-2xl border border-amber-200 bg-white"><div class="grid gap-2 p-3 sm:grid-cols-3"><template x-for="(photo, index) in guardPhotos" :key="photo"><img :src="photo" :alt="`Fotografía ${index + 1} de la Guardia Indígena`" :class="index === 0 ? 'h-40 sm:col-span-2 sm:row-span-2' : 'h-20 sm:h-20'" class="w-full rounded-lg object-cover"></template></div><div class="p-4 pt-1"><h3 class="text-xl font-black">Guardia Indígena</h3><p class="mt-2 text-sm leading-6 text-slate-700" x-text="previewGuard()"></p></div></article></template>
                            </section>
                        </div>
                    </template>
                    <template x-if="layout === 'institutional'">
                        <div class="overflow-hidden rounded-3xl border border-amber-200 bg-white">
                            <div class="relative h-72 sm:h-[390px]"><img :src="cover" :alt="previewName()" class="absolute inset-0 h-full w-full object-cover"><div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 to-transparent"></div><div class="absolute bottom-0 p-7 text-white sm:p-10"><p class="text-sm font-bold uppercase tracking-widest text-amber-200">Periodo <span x-text="previewYear()"></span></p><h3 class="mt-2 text-4xl font-black" x-text="previewName()"></h3><p class="mt-2 text-lg">Gobernador del Resguardo</p></div></div>
                            <template x-if="governorPhotos.length">                            <template x-if="governorPhotos.length"><div class="grid grid-cols-2 gap-3 p-6 sm:grid-cols-3"><template x-for="(photo, index) in governorPhotos" :key="photo"><img :src="photo" :alt="`Foto adicional ${index + 1} del gobernador`" class="h-32 w-full rounded-xl object-cover"></template></div></template></template>
                            <div class="grid gap-6 p-6 md:grid-cols-2"><template x-if="corporationPhotos.length"><div><h3 class="text-2xl font-black">Honorable Corporación</h3><p class="mt-3 text-sm leading-7 text-slate-700" x-text="previewCorporation()"></p><div class="mt-4 grid grid-cols-2 gap-2"><template x-for="(photo, index) in corporationPhotos" :key="photo"><img :src="photo" :alt="`Fotografía ${index + 1} de la Corporación`" class="h-32 w-full rounded-xl object-cover"></template></div></div></template><template x-if="guardPhotos.length"><div><h3 class="text-2xl font-black">Guardia Indígena</h3><p class="mt-3 text-sm leading-7 text-slate-700" x-text="previewGuard()"></p><div class="mt-4 grid grid-cols-2 gap-2"><template x-for="(photo, index) in guardPhotos" :key="photo"><img :src="photo" :alt="`Fotografía ${index + 1} de la Guardia Indígena`" class="h-32 w-full rounded-xl object-cover"></template></div></div></template></div>
                        </div>
                    </template>
                    <template x-if="layout === 'gallery'">
                        <div class="space-y-5">
                            <section class="grid gap-3 sm:grid-cols-3"><img :src="cover" :alt="previewName()" class="h-60 w-full rounded-2xl object-cover sm:col-span-2 sm:h-80"><template x-for="(photo, index) in governorPhotos" :key="photo"><img :src="photo" :alt="`Foto adicional ${index + 1} del gobernador`" class="h-60 w-full rounded-2xl object-cover sm:h-80"></template><template x-if="corporationPhotos.length"><img :src="corporationPhotos[0]" alt="Corporación" class="h-60 w-full rounded-2xl object-cover sm:h-80"></template></section>
                            <section class="rounded-2xl border border-amber-200 bg-white p-6"><p class="text-sm font-bold uppercase tracking-widest text-amber-800">Álbum <span x-text="previewYear()"></span></p><h3 class="mt-2 text-3xl font-black text-slate-900" x-text="previewName()"></h3><p class="mt-4 text-sm leading-7 text-slate-700" x-text="previewDescription()"></p><div class="mt-5 grid gap-5 sm:grid-cols-2"><template x-if="corporationPhotos.length"><div><h4 class="font-bold">Honorable Corporación</h4><p class="mt-2 text-sm leading-6 text-slate-700" x-text="previewCorporation()"></p></div></template><template x-if="guardPhotos.length"><div><h4 class="font-bold">Guardia Indígena</h4><p class="mt-2 text-sm leading-6 text-slate-700" x-text="previewGuard()"></p></div></template></div></section>
                            <template x-if="corporationPhotos.length || guardPhotos.length"><div class="grid grid-cols-2 gap-3 sm:grid-cols-3"><template x-for="(photo, index) in corporationPhotos" :key="photo"><img :src="photo" :alt="`Fotografía ${index + 1} de la Corporación`" class="h-32 w-full rounded-xl object-cover"></template><template x-for="(photo, index) in guardPhotos" :key="photo"><img :src="photo" :alt="`Fotografía ${index + 1} de la Guardia Indígena`" class="h-32 w-full rounded-xl object-cover"></template></div></template>
                        </div>
                    </template>
                </div>
                <p class="px-5 pb-5 text-center text-xs text-slate-500">La vista previa no guarda cambios.</p>
            </section>
        </div>
    </main>
@endsection
