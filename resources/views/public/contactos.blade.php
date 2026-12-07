@extends('public.layout')

@section('title', 'Contactos')

@section('content')
    @php
        $contactos = [
            ['iniciales' => 'JC', 'cargo' => 'Gobernador', 'nombre' => 'Jeisson Chalpartar', 'telefono' => '310 743 4494', 'tel' => '+573107434494'],
            ['iniciales' => 'EG', 'cargo' => 'Secretario', 'nombre' => 'Esteban Getial', 'telefono' => '323 361 9773', 'tel' => '+573233619773'],
            ['iniciales' => 'WS', 'cargo' => 'Tesorero', 'nombre' => 'Willian Sanchez', 'telefono' => '312 732 5381', 'tel' => '+573127325381'],
            ['iniciales' => 'JA', 'cargo' => 'Secretario de Educación y Cultura', 'nombre' => 'Jhonatan Altamirano', 'telefono' => '315 815 8361', 'tel' => '+573158158361'],
            ['iniciales' => 'VB', 'cargo' => 'Secretaria de Salud', 'nombre' => 'Viviana Benavides', 'telefono' => '320 745 4675', 'tel' => '+573207454675'],
        ];
    @endphp

    <section class="bg-slate-100 text-slate-800">
        <div class="h-2 bg-[repeating-linear-gradient(90deg,#0b3c5d_0px,#0b3c5d_14px,#35536a_14px,#35536a_24px,#9aa0a6_24px,#9aa0a6_34px,#35536a_34px,#35536a_44px)]"></div>

        <div class="max-w-5xl mx-auto px-5 sm:px-8 py-10 sm:py-14">
            <div class="flex items-center gap-3 mb-7">
                <span class="text-lg">📋</span>
                <h2 class="font-serif text-2xl sm:text-3xl text-[#0b3c5d] font-semibold">Directorio de Funcionarios</h2>
                <div class="h-px flex-1 bg-gradient-to-r from-blue-600/60 to-transparent"></div>
            </div>

            <div class="rounded-r-xl border border-slate-200 border-l-4 border-l-blue-700 bg-white p-4 sm:p-5 flex items-start gap-3 text-slate-600 mb-8">
                <span class="mt-1 size-2.5 rounded-full bg-blue-500 ring-4 ring-blue-100 animate-pulse shrink-0"></span>
                <p class="text-sm sm:text-base"><strong class="text-slate-800">Líneas disponibles</strong> en horario de atención. Toca cualquier tarjeta para llamar directamente desde tu celular.</p>
            </div>

            <div class="space-y-3">
                @foreach ($contactos as $contacto)
                    <a href="tel:{{ $contacto['tel'] }}" class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white flex items-center gap-0 transition duration-200 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-900/10">
                        <span class="self-stretch w-1.5 bg-gradient-to-b from-[#0b3c5d] to-[#35536a] transition-all group-hover:w-2"></span>

                        <span class="mx-4 sm:mx-5 size-12 sm:size-14 rounded-full border-2 border-blue-900/15 bg-blue-50 flex items-center justify-center font-serif font-bold text-lg text-[#0b3c5d] transition group-hover:bg-[#0b3c5d] group-hover:text-white">{{ $contacto['iniciales'] }}</span>

                        <span class="py-4 sm:py-5 flex-1 min-w-0">
                            <span class="inline-flex items-center rounded-md bg-orange-50 px-2 py-0.5 text-[11px] sm:text-xs tracking-[0.12em] uppercase font-bold text-orange-700 border border-orange-200">{{ $contacto['cargo'] }}</span>
                            <span class="block font-serif text-xl sm:text-2xl text-slate-800 leading-tight">{{ $contacto['nombre'] }}</span>
                            <span class="mt-1 inline-flex items-center gap-1.5 text-sm text-slate-500 font-semibold">
                                <svg class="size-3.5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 3.07 9.8 19.79 19.79 0 0 1 .22 1.18 2 2 0 0 1 2.22 0h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L6.91 7.09a16 16 0 0 0 6 6l.56-.56a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                {{ $contacto['telefono'] }}
                            </span>
                        </span>

                        <span class="mx-4 sm:mx-5 size-10 rounded-full border border-blue-900/20 bg-blue-50 flex items-center justify-center transition group-hover:bg-[#0b3c5d] group-hover:rotate-12 group-hover:scale-110">
                            <svg class="size-4 text-[#0b3c5d] transition group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 3.07 9.8 19.79 19.79 0 0 1 .22 1.18 2 2 0 0 1 2.22 0h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L6.91 7.09a16 16 0 0 0 6 6l.56-.56a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="mt-10 border-t border-slate-200 pt-7 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 flex items-center gap-3">
                    <span class="size-10 rounded-xl border border-blue-900/10 bg-blue-50 flex items-center justify-center text-lg">📍</span>
                    <span>
                        <span class="block text-[11px] tracking-[0.16em] uppercase font-bold text-slate-500">Ubicación</span>
                        <span class="block text-sm sm:text-base font-semibold text-slate-800">Yascual, Providencia — Nariño</span>
                    </span>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 flex items-center gap-3">
                    <span class="size-10 rounded-xl border border-blue-900/10 bg-blue-50 flex items-center justify-center text-lg">🕐</span>
                    <span>
                        <span class="block text-[11px] tracking-[0.16em] uppercase font-bold text-slate-500">Horario de atención</span>
                        <span class="block text-sm sm:text-base font-semibold text-slate-800">Lunes a Viernes, 8:00am – 5:00pm</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="h-1.5 bg-[repeating-linear-gradient(90deg,#e2e8f0_0px,#e2e8f0_8px,#2563eb_8px,#2563eb_10px,#e2e8f0_10px,#e2e8f0_18px,#cbd5e1_18px,#cbd5e1_26px,#334155_26px,#334155_28px,#cbd5e1_28px,#cbd5e1_36px)]"></div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('a[href^="tel:"]').forEach((card) => {
            card.addEventListener('click', function (event) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);

                ripple.style.width = `${size}px`;
                ripple.style.height = `${size}px`;
                ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
                ripple.style.top = `${event.clientY - rect.top - size / 2}px`;
                ripple.className = 'absolute rounded-full bg-blue-900/10 scale-0 animate-[ping_.6s_ease-out] pointer-events-none';

                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 650);
            });
        });
    </script>
@endpush
