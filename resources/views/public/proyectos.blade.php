@extends('public.layout')

@section('title', 'Proyectos')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-b from-yellow-300 to-amber-50 fade-up">
        <div class="absolute inset-0 bg-gradient-to-r from-yellow-300/80 to-amber-100/70"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(251,191,36,0.4),transparent_55%)]"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-10 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-10 lg:gap-16 items-center">
                <div class="flex justify-center lg:justify-start">
                    <div class="relative">
                        <div class="absolute inset-0 bg-yellow-400/60 rounded-full blur-3xl"></div>
                        <div class="relative w-60 h-60 lg:w-80 lg:h-80 rounded-full overflow-hidden bg-red-900 shadow-[0_25px_60px_rgba(0,0,0,0.25)] ring-4 ring-amber-200">
                            <img src="/storage/images/com.jpeg" alt="Proyecto" class="w-full h-full object-cover" decoding="async" fetchpriority="high">
                        </div>
                    </div>
                </div>

                
                <div class="text-center lg:text-left">
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900">Construyendo Comunidad, Preservando Tradiciones</h1>
                    <p class="text-slate-700 mt-4 text-base md:text-lg max-w-2xl lg:max-w-none">Trabajamos unidos para fortalecer nuestras raíces y construir un futuro lleno de oportunidades para toda la comunidad.</p>

                    <div class="mt-8 flex flex-wrap justify-center lg:justify-start gap-8">
                        <div class="text-center">
                            <div class="text-3xl font-black text-amber-700">15+</div>
                            <div class="text-sm text-slate-700">Proyectos en proceso</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-black text-amber-700">20+</div>
                            <div class="text-sm text-slate-700">Proyectos completados</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-black text-amber-700">30+</div>
                            <div class="text-sm text-slate-700">Eventos comunitarios</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-white rounded-[40px] -mt-10 relative z-10 fade-up">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.15fr] gap-10 lg:gap-16 items-center">
                <div class="overflow-hidden rounded-3xl shadow-[0_18px_40px_rgba(0,0,0,0.25)] h-72 md:h-[420px]">
                    @if($heroImage)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($heroImage->file_path) }}" alt="Desarrollo" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    @else
                        <img src="/storage/images/comunidad.jpeg" alt="Desarrollo" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    @endif
                </div>
                <div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900">Comprometidos con el Desarrollo Integral de Nuestra Comunidad</h2>
                    <p class="text-slate-600 mt-4 text-base md:text-lg">Unidos en la preservación de nuestra herencia, forjamos un futuro sostenible para todos.</p>
                    <div class="mt-8 space-y-4">
                        <div class="barra" data-value="70">
                            <div class="text-sm font-semibold text-slate-700">Preservación Cultural y Tradiciones Ancestrales</div>
                            <div class="progress mt-2 h-3 rounded-full bg-slate-100 overflow-hidden">
                                <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                            </div>
                        </div>
                        <div class="barra" data-value="85">
                            <div class="text-sm font-semibold text-slate-700">Protección del Territorio y Medio Ambiente</div>
                            <div class="progress mt-2 h-3 rounded-full bg-slate-100 overflow-hidden">
                                <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                            </div>
                        </div>
                        <div class="barra" data-value="50">
                            <div class="text-sm font-semibold text-slate-700">Proyectos de Desarrollo Social</div>
                            <div class="progress mt-2 h-3 rounded-full bg-slate-100 overflow-hidden">
                                <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                            </div>
                        </div>
                        <div class="barra" data-value="90">
                            <div class="text-sm font-semibold text-slate-700">Unidad y Liderazgo Comunitario</div>
                            <div class="progress mt-2 h-3 rounded-full bg-slate-100 overflow-hidden">
                                <div class="progress-fill h-full rounded-full bg-gradient-to-r from-yellow-400 to-amber-600"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gradient-to-br from-yellow-300/90 to-amber-100/90 fade-up py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.2fr] gap-10 lg:gap-16 items-center">
                <div class="h-72 md:h-[360px] overflow-hidden rounded-3xl shadow-[0_18px_40px_rgba(0,0,0,0.25)]">
                    <img src="/storage/images/gobernador.jpeg" alt="Gobernador"  class="w-full h-full object-cover [mask-image:linear-gradient(to_right,transparent_0%,black_20%,black_80%,transparent_100%)]">
                </div>
                <div class="anim-text">
                    <h2 class="text-4xl font-black text-slate-900">Jeisson Chalpartar</h2>
                    <p class="text-lg font-semibold text-amber-800 mt-2">Gobernador</p>
                    <div class="mt-4 h-1 w-24 rounded-full bg-amber-800"></div>
                    <p class="mt-6 text-slate-700 text-base md:text-lg max-w-xl">Lideramos con responsabilidad, identidad y compromiso hacia nuestra comunidad.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gradient-to-b from-amber-50 to-amber-200/60 fade-up">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_1fr] gap-10 lg:gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-black text-slate-900">Honorable Corporación</h2>
                    <p class="text-lg font-semibold text-amber-800 mt-2">Resguardo de Yascual</p>
                    <div class="mt-4 h-1 w-24 rounded-full bg-amber-800"></div>
                    <p class="mt-6 text-slate-700 text-base md:text-lg max-w-xl">Fortalecemos nuestras raíces ancestrales, promoviendo el respeto, la identidad cultural y el desarrollo integral de nuestra comunidad.</p>
                </div>
                <div class="relative">
                    <div class="h-96 md:h-[300px] overflow-hidden rounded-2xl shadow-2xl">
                        <img src="/storage/images/corporacion.jpeg" alt="Comunidad" class="w-full h-full object-cover [mask-image:linear-gradient(to_left,black_75%,transparent_100%)]" loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-gradient-to-b from-amber-50 to-amber-100/70 fade-up">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 lg:py-20">
            <div class="text-center">
                <h2 class="text-3xl md:text-4xl font-black text-slate-900">Guardia Indígena</h2>
                <p class="text-slate-700 mt-3">Protección, autonomía y defensa del territorio.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
                <div class="lg:col-span-2 overflow-hidden rounded-3xl shadow-[0_18px_40px_rgba(0,0,0,0.25)] h-72 md:h-[420px]">
                    <img src="/storage/images/guardia.jpeg" alt="Guardia Indígena" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="grid grid-rows-2 gap-6">
                    <div class="overflow-hidden rounded-2xl shadow-[0_18px_40px_rgba(0,0,0,0.2)] h-40 md:h-[200px]">
                        <img src="/storage/images/guardia1.jpeg" alt="Guardia Indígena" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-2xl shadow-[0_18px_40px_rgba(0,0,0,0.2)] h-40 md:h-[200px]">
                        <img src="/storage/images/guardia3.jpeg" alt="Guardia Indígena" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.9s ease;
        }

        .fade-up.show {
            opacity: 1;
            transform: translateY(0);
        }

        .anim-text {
            opacity: 0;
            transform: translateX(50px);
            transition: all 1s ease;
        }

        .anim-text.show {
            opacity: 1;
            transform: translateX(0);
        }

        .progress-fill {
            width: 0;
            transition: width 1.5s ease;
        }
    </style>

    <script>
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                entry.target.classList.add('show');

                entry.target.querySelectorAll('.anim-text').forEach(text => {
                    text.classList.add('show');
                });

                entry.target.querySelectorAll('.barra').forEach(barra => {
                    const valor = barra.dataset.value || '0';
                    const fill = barra.querySelector('.progress-fill');
                    if (fill) {
                        fill.style.width = `${valor}%`;
                    }
                });
            });
        }, { threshold: 0.3 });

        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    </script>
@endsection
