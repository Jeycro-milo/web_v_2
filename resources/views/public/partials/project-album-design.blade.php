@php
    $governorImages = $album->images->where('section', 'gobernador');
    $corporationImages = $album->images->where('section', 'corporation');
    $guardImages = $album->images->where('section', 'guardia');
    $corporationCover = $corporationImages->first();
    $guardCover = $guardImages->first();
@endphp

<div class="overflow-hidden rounded-[2rem] border border-amber-100/80 bg-gradient-to-br from-white via-amber-50/80 to-stone-100/80 shadow-[0_24px_70px_rgba(59,43,20,0.12)]">
@if ($album->layout === 'institutional')
    <section class="relative mx-4 mt-6 min-h-[420px] overflow-hidden rounded-[2rem] bg-slate-900 shadow-xl sm:mx-6 lg:mx-8">
        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($album->governor_photo) }}" alt="Gobernador {{ $album->governor_name }}, periodo {{ $album->year }}" width="{{ $album->governor_photo_width ?: 1200 }}" height="{{ $album->governor_photo_height ?: 800 }}" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 p-7 text-white sm:p-12">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-200">Periodo {{ $album->year }}</p>
            <h{{ $headingLevel }} class="mt-3 text-4xl font-black md:text-6xl">{{ $album->governor_name }}</h{{ $headingLevel }}>
            <p class="mt-3 text-lg text-white/85">Gobernador del Resguardo Indígena de Yascual</p>
            <p class="mt-4 max-w-2xl leading-7 text-white/85">{{ $album->governor_description ?: 'Memoria de las autoridades y de la comunidad durante este periodo.' }}</p>
        </div>
    </section>
    @if ($governorImages->isNotEmpty())
        <div class="mx-4 mt-4 grid grid-cols-2 gap-3 sm:mx-6 sm:grid-cols-3 lg:mx-8">
            @foreach ($governorImages as $image)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text ?: 'Gobernador del Resguardo de Yascual' }}" width="{{ $image->width ?: 1200 }}" height="{{ $image->height ?: 800 }}" class="h-40 w-full rounded-2xl object-cover" loading="lazy" decoding="async">
            @endforeach
        </div>
    @endif
@elseif ($album->layout === 'gallery')
    <section class="mx-4 mt-6 overflow-hidden rounded-[2rem] border border-amber-100 bg-white p-4 shadow-xl sm:mx-6 sm:p-6 lg:mx-8">
        <div class="grid gap-5 lg:grid-cols-[1.25fr_0.75fr]">
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($album->governor_photo) }}" alt="Portada del gobernador {{ $album->governor_name }}, periodo {{ $album->year }}" width="{{ $album->governor_photo_width ?: 1200 }}" height="{{ $album->governor_photo_height ?: 800 }}" class="h-72 w-full rounded-2xl object-cover sm:h-[440px]" fetchpriority="high">
            <div class="flex flex-col justify-center rounded-2xl bg-amber-50 p-6 sm:p-8">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-800">Memoria · {{ $album->year }}</p>
                <h{{ $headingLevel }} class="mt-3 text-3xl font-black text-slate-900 md:text-4xl">{{ $album->governor_name }}</h{{ $headingLevel }}>
                <p class="mt-3 font-semibold text-slate-700">Gobernador del Resguardo</p>
                <p class="mt-5 leading-7 text-slate-700">{{ $album->governor_description ?: 'Memoria de las autoridades y de la comunidad durante este periodo.' }}</p>
            </div>
        </div>
        @if ($governorImages->isNotEmpty())
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($governorImages as $image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text ?: 'Gobernador del Resguardo de Yascual' }}" width="{{ $image->width ?: 1200 }}" height="{{ $image->height ?: 800 }}" class="h-40 w-full rounded-2xl object-cover" loading="lazy" decoding="async">
                @endforeach
            </div>
        @endif
    </section>
@else
    <section class="mt-6 overflow-hidden rounded-t-[2rem] bg-gradient-to-br from-white via-amber-50/80 to-stone-100/60 py-10 sm:py-12 lg:py-16">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_1.2fr] lg:gap-16 lg:px-10">
            <div class="h-72 overflow-hidden rounded-3xl shadow-[0_18px_40px_rgba(0,0,0,0.25)] md:h-[360px]">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($album->governor_photo) }}" alt="Gobernador {{ $album->governor_name }}, periodo {{ $album->year }}" width="{{ $album->governor_photo_width ?: 1200 }}" height="{{ $album->governor_photo_height ?: 800 }}" class="h-full w-full object-cover" fetchpriority="high">
            </div>
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-800">Gobernador · {{ $album->year }}</p>
                <h{{ $headingLevel }} class="mt-2 text-4xl font-black text-slate-900">{{ $album->governor_name }}</h{{ $headingLevel }}>
                <p class="mt-2 text-lg font-semibold text-amber-800">Gobernador del Resguardo</p>
                <div class="mt-4 h-1 w-24 rounded-full bg-amber-800"></div>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-700">{{ $album->governor_description ?: 'Lideramos con responsabilidad, identidad y compromiso hacia nuestra comunidad.' }}</p>
                @if ($governorImages->isNotEmpty())
                    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($governorImages as $image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text ?: 'Gobernador del Resguardo de Yascual' }}" width="{{ $image->width ?: 1200 }}" height="{{ $image->height ?: 800 }}" class="h-32 w-full rounded-xl object-cover" loading="lazy" decoding="async">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($corporationImages->isNotEmpty())
        <section class="border-t border-white/80 bg-gradient-to-br from-amber-50/70 via-white to-amber-100/50 py-10 sm:py-12 lg:py-16">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1.2fr_1fr] lg:gap-16 lg:px-10">
                <div>
                    <h2 class="text-4xl font-black text-slate-900">Honorable Corporación</h2>
                    <p class="mt-2 text-lg font-semibold text-amber-800">Resguardo de Yascual</p>
                    <div class="mt-4 h-1 w-24 rounded-full bg-amber-800"></div>
                    <p class="mt-6 max-w-xl text-base leading-7 text-slate-700">{{ $album->corporation_description ?: 'Fortalecemos nuestras raíces ancestrales, promoviendo el respeto, la identidad cultural y el desarrollo integral de nuestra comunidad.' }}</p>
                </div>
                @if ($corporationCover)
                    <div class="relative">
                        <div class="h-80 overflow-hidden rounded-2xl shadow-2xl md:h-[300px]">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($corporationCover->file_path) }}" alt="{{ $corporationCover->alt_text ?: 'Corporación del Resguardo Indígena de Yascual' }}" width="{{ $corporationCover->width ?: 1200 }}" height="{{ $corporationCover->height ?: 800 }}" class="h-full w-full object-cover" loading="lazy" decoding="async">
                        </div>
                    </div>
                @endif
            </div>
            @if ($corporationImages->count() > 1)
                <div class="mx-auto mt-5 grid max-w-7xl grid-cols-2 gap-3 px-4 sm:grid-cols-3 sm:px-6 lg:px-10">
                    @foreach ($corporationImages->skip(1) as $image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text ?: 'Corporación del Resguardo de Yascual' }}" width="{{ $image->width ?: 1200 }}" height="{{ $image->height ?: 800 }}" class="h-40 w-full rounded-xl object-cover" loading="lazy" decoding="async">
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if ($guardImages->isNotEmpty())
        <section class="rounded-b-[2rem] border-t border-white/80 bg-gradient-to-br from-amber-50/50 via-white to-stone-100/80 py-10 sm:py-12 lg:py-16">
            <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-10">
                <h2 class="text-3xl font-black text-slate-900 md:text-4xl">Guardia Indígena</h2>
                <p class="mt-3 text-slate-700">{{ $album->guard_description ?: 'Protección, autonomía y defensa del territorio.' }}</p>
            </div>

            <div class="mx-auto mt-10 grid max-w-7xl grid-cols-1 items-stretch gap-6 px-4 lg:grid-cols-3 sm:px-6 lg:px-10">
                <div class="h-72 overflow-hidden rounded-3xl shadow-[0_18px_40px_rgba(0,0,0,0.25)] md:h-[420px] {{ $guardImages->count() > 1 ? 'lg:col-span-2' : 'lg:col-span-3' }}">
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($guardCover->file_path) }}" alt="{{ $guardCover->alt_text ?: 'Guardia Indígena protegiendo el territorio de Yascual' }}" width="{{ $guardCover->width ?: 1200 }}" height="{{ $guardCover->height ?: 800 }}" class="h-full w-full object-cover" loading="lazy" decoding="async">
                </div>
                @if ($guardImages->count() > 1)
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1">
                        @foreach ($guardImages->skip(1) as $image)
                            <div class="h-40 overflow-hidden rounded-2xl shadow-[0_18px_40px_rgba(0,0,0,0.2)] md:h-[200px]">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text ?: 'Integrantes de la Guardia Indígena de Yascual' }}" width="{{ $image->width ?: 1200 }}" height="{{ $image->height ?: 800 }}" class="h-full w-full object-cover" loading="lazy" decoding="async">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif
@endif

@if ($album->layout !== 'editorial' && ($corporationImages->isNotEmpty() || $guardImages->isNotEmpty()))
    <div class="grid gap-4 border-t border-amber-100/80 bg-gradient-to-b from-white/70 to-amber-50/80 p-4 sm:gap-6 sm:p-6 lg:grid-cols-2 lg:p-8">
        @if ($corporationImages->isNotEmpty())
            <section class="overflow-hidden rounded-3xl border border-amber-100 bg-white shadow-sm">
                <div class="p-6 sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-800">Autoridades</p>
                    <h2 class="mt-2 text-2xl font-black text-slate-900">Honorable Corporación</h2>
                    <p class="mt-4 leading-7 text-slate-700">{{ $album->corporation_description ?: 'Memoria de la Honorable Corporación del Resguardo durante este periodo.' }}</p>
                </div>
                <div class="grid gap-3 px-6 pb-6 sm:grid-cols-2 sm:px-8 sm:pb-8">
                    @foreach ($corporationImages as $image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text ?: 'Honorable Corporación del Resguardo de Yascual' }}" width="{{ $image->width ?: 1200 }}" height="{{ $image->height ?: 800 }}" class="h-56 w-full rounded-2xl object-cover" loading="lazy" decoding="async">
                    @endforeach
                </div>
            </section>
        @endif

        @if ($guardImages->isNotEmpty())
            <section class="overflow-hidden rounded-3xl border border-amber-100 bg-white shadow-sm">
                <div class="p-6 sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-800">Cuidado del territorio</p>
                    <h2 class="mt-2 text-2xl font-black text-slate-900">Guardia Indígena</h2>
                    <p class="mt-4 leading-7 text-slate-700">{{ $album->guard_description ?: 'Memoria de la Guardia Indígena y su trabajo por la protección del territorio.' }}</p>
                </div>
                <div class="grid gap-3 px-6 pb-6 sm:grid-cols-2 sm:px-8 sm:pb-8">
                    @foreach ($guardImages as $image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $image->alt_text ?: 'Guardia Indígena del Resguardo de Yascual' }}" width="{{ $image->width ?: 1200 }}" height="{{ $image->height ?: 800 }}" class="h-56 w-full rounded-2xl object-cover" loading="lazy" decoding="async">
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endif
</div>
