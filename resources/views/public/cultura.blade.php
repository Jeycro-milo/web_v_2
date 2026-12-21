@extends('public.layout')

@section('title', 'Cultura')
@section('meta_title', 'Cultura y tradiciones del Resguardo Indígena de Yascual')
@section('meta_description', 'Descubre las tradiciones, las costumbres, los eventos culturales y la identidad del Resguardo Indígena de Yascual.')

@section('content')
    <canvas id="cultura-notes-canvas" class="fixed inset-0 pointer-events-none z-30 opacity-0 transition-opacity duration-300 ease-out"></canvas>

    <section class="relative overflow-hidden border-b border-[#e5d9c3] bg-gradient-to-br from-[#eee3cf] via-[#f5efe3] to-[#e8ede5]">
        <div class="pointer-events-none absolute right-0 top-0 h-64 w-64 rounded-full bg-emerald-200/30 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-16 left-1/4 h-40 w-80 rounded-full bg-amber-200/40 blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-10">
            <div class="text-center">
                <h1 class="mb-2 text-4xl font-black text-slate-900 md:text-5xl">Nuestra Cultura</h1>
                <p class="text-base text-slate-600 md:text-lg">Identidad, tradición y sabiduría ancestral</p>
            </div>
        </div>
    </section>

    <section class="bg-[#f3ede1] py-8">
      <div class="mx-auto max-w-7xl space-y-10 px-6 lg:px-8">
        <div class="rounded-2xl border border-[#e5d9c3] bg-[#fbf7ed] p-6 shadow-sm">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-yellow-400 rounded-2xl mb-4 shadow-2xl">🎵</div>
                <h2 class="mb-2 text-3xl font-black text-slate-900">Nuestro Himno</h2>
                <p class="text-sm text-slate-600">El canto que nos une como comunidad</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="rounded-2xl border border-[#e5d9c3] bg-[#f6efe2] p-5">
                        <h3 class="mb-3 text-base font-bold text-slate-900">Reproductor de audio</h3>
                        <audio id="cultura-audio" preload="metadata">
                            <source src="{{ asset('audio/audio.mp3') }}" type="audio/mpeg">
                        </audio>

                        <div class="flex h-24 items-end gap-1 overflow-hidden rounded-xl border border-slate-200 bg-slate-900 p-3" id="cultura-bars"></div>

                        <div class="mt-4">
                            <div class="h-2 bg-slate-800/60 rounded-full cursor-pointer" id="cultura-progress">
                                <div id="cultura-progress-fill" class="h-full bg-gradient-to-r from-blue-500 to-yellow-400 rounded-full" style="width: 0%"></div>
                            </div>
                            <div class="mt-2 flex justify-between font-mono text-xs text-slate-500">
                                <span id="cultura-current">0:00</span>
                                <span id="cultura-duration">0:00</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-center gap-4">
                            <button id="cultura-mute" class="rounded-lg border border-[#d8cbb5] bg-[#f7f1e6] px-3 py-2 text-[#36554b] transition hover:bg-[#eee3d2]">🔊</button>
                            <button id="cultura-play" class="rounded-xl bg-blue-700 px-5 py-2 font-semibold text-white">▶</button>
                        </div>

                        <div class="mt-4 text-xs text-slate-500">
                            Reemplaza el archivo en public/audio/audio.mp3
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#e5d9c3] bg-[#f6efe2] p-6">
                    <h3 class="mb-3 text-2xl font-black text-slate-900">Himno del Resguardo de Yascual</h3>
                    <div class="space-y-2 text-sm leading-relaxed text-slate-700">
                        <p class="font-semibold">Coro</p>
                        <p>Comuneros de nuestro Yascual,</p>
                        <p>con lucha, amor y autoridad;</p>
                        <p>proclamando derechos del indio</p>
                        <p>justicia, opinión, libertad... (Bis)</p>
                        <p class="h-3"></p>
                        <p class="font-semibold">I</p>
                        <p>Ancestrales de nuestro resguardo,</p>
                        <p>una historia que no pasara;</p>
                        <p>cultivemos el pensar del indio</p>
                        <p>que en su sangre se siente llevar.</p>
                        <p class="h-3"></p>
                        <p class="font-semibold">II</p>
                        <p>la justicia que hoy empuñamos</p>
                        <p>la hacemos en nombre de Dios;</p>
                        <p>defendiendo la vida y la tierra,</p>
                        <p>para el indio el derecho mayor.</p>
                        <p class="h-3"></p>
                        <p class="font-semibold">III</p>
                        <p>Espiritus de nuestros aricestros</p>
                        <p>en la tierra danzando estan,</p>
                        <p>entre cuevas, chorreras y rios:</p>
                        <p>Aqua Rusia, Pailon, Chachacal..</p>
                        <p class="h-3"></p>
                        <p class="font-semibold">IV</p>
                        <p>Por el norte esta el infiernillo,</p>
                        <p>y al sur el páramo de Alpan;</p>
                        <p>en el sungo esta el Panecillo,</p>
                        <p>por los lados: Salado y Pacual.</p>
                        <p class="h-3"></p>
                        <p class="font-semibold">V</p>
                        <p>Territorio de los Chalacan,</p>
                        <p>Maingual, Cuaichat, Tez, Getial...</p>
                        <p>apelidos de nuestros nativos</p>
                        <p>descendientes del cacique Asgual.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-[#e5d9c3] bg-[#fbf7ed] p-6 shadow-sm">
                <h3 class="mb-3 text-xl font-bold text-slate-900">Nuestra Historia</h3>
                <p class="text-slate-600">El Resguardo de Yascual es una comunidad indígena con profundas raíces ancestrales en la región de Nariño. Durante generaciones, hemos preservado nuestras tradiciones, lengua y cosmovisión.</p>
            </div>
            <div class="rounded-2xl border border-[#e5d9c3] bg-[#fbf7ed] p-6 shadow-sm">
                <h3 class="mb-3 text-xl font-bold text-slate-900">Territorio Sagrado</h3>
                <p class="text-slate-600">Nuestro territorio es mucho más que tierra; es el espacio donde convergen lo material y lo espiritual. Cada montaña, río y valle tiene un significado especial.</p>
            </div>
            <div class="rounded-2xl border border-[#e5d9c3] bg-[#fbf7ed] p-6 shadow-sm">
                <h3 class="mb-3 text-xl font-bold text-slate-900">Tradiciones Vivas</h3>
                <p class="text-slate-600">Mantenemos vivas nuestras prácticas ancestrales: medicina tradicional, artesanías, ceremonias espirituales y cultivos tradicionales.</p>
            </div>
            <div class="rounded-2xl border border-[#e5d9c3] bg-[#fbf7ed] p-6 shadow-sm">
                <h3 class="mb-3 text-xl font-bold text-slate-900">Lengua Ancestral</h3>
                <p class="text-slate-600">Nuestra lengua es el vehículo de nuestra identidad cultural. A través de ella transmitimos conocimientos, historias y valores que definen quiénes somos.</p>
            </div>
        </div>

        <div class="rounded-2xl border border-[#e5d9c3] bg-[#eee6d6] p-6">
            <div class="mb-6">
                <h3 class="mb-1.5 text-2xl font-black text-slate-900">Eventos Culturales</h3>
                <p class="text-sm text-slate-600">Agenda cultural y encuentros comunitarios</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($events as $event)
                    @php
                        $cover = $event->images->first();
                        $startsAt = $event->starts_at ? \Illuminate\Support\Carbon::parse($event->starts_at) : null;
                        $endsAt = $event->ends_at ? \Illuminate\Support\Carbon::parse($event->ends_at) : null;
                    @endphp
                    <article class="group relative overflow-hidden rounded-2xl border border-[#e5d9c3] bg-[#fbf7ed] shadow-sm transition-all hover:-translate-y-1 hover:border-emerald-400 hover:shadow-xl">
                        <div class="relative h-48 overflow-hidden">
                            @if ($cover)
                                <a href="{{ $event->public_url }}" aria-label="Ver evento: {{ $event->title }}">
                                    <img src="{{ \App\Helpers\ImageHelper::url($cover->file_path) }}" alt="{{ $cover->alt_text ?: $event->title }}" width="{{ $cover->width ?: 1200 }}" height="{{ $cover->height ?: 800 }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                                </a>
                            @else
                                <a href="{{ $event->public_url }}" aria-label="Ver evento: {{ $event->title }}" class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-500 text-3xl">📅</a>
                            @endif
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <h4 class="text-base font-bold text-slate-900"><a href="{{ $event->public_url }}" class="hover:text-emerald-800">{{ $event->title }}</a></h4>
                                <span class="text-xs px-3 py-1 bg-blue-600 text-white rounded-full font-semibold">Evento</span>
                            </div>

                            <p class="line-clamp-3 text-sm text-slate-600">{{ $event->description ?: 'Sin descripción disponible.' }}</p>

                            <div class="space-y-1 text-xs text-slate-500">
                                @if ($startsAt)
                                    <div>Inicio: {{ $startsAt->format('d/m/Y H:i') }}</div>
                                @endif
                                @if ($event->location)
                                    <div>Ubicación: {{ $event->location }}</div>
                                @endif
                            </div>
                            <a href="{{ $event->public_url }}" class="inline-flex text-sm font-semibold text-emerald-800 hover:text-emerald-950">Ver evento <span aria-hidden="true" class="ml-1">→</span></a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-[#e5d9c3] bg-[#fbf7ed] p-12 text-center lg:col-span-3">
                        <div class="text-slate-700 text-5xl mb-4">🎉</div>
                        <h4 class="mb-2 text-xl font-bold text-slate-900">No hay eventos</h4>
                        <p class="text-sm text-slate-500">Regresa pronto para conocer las próximas actividades.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-[#d7dfd1] bg-[#e8ede5] p-6 text-center">
            <p class="text-slate-700">"Nuestra cultura es el alma de nuestro pueblo. Cada tradición, cada canto, cada historia compartida fortalece nuestra identidad."</p>
            <p class="mt-2 text-xs text-slate-500">— Sabiduría ancestral de Yascual</p>
        </div>
      </div>
    </section>

    <script>
        const audio = document.getElementById('cultura-audio');
        const playBtn = document.getElementById('cultura-play');
        const muteBtn = document.getElementById('cultura-mute');
        const progress = document.getElementById('cultura-progress');
        const progressFill = document.getElementById('cultura-progress-fill');
        const currentEl = document.getElementById('cultura-current');
        const durationEl = document.getElementById('cultura-duration');
        const bars = document.getElementById('cultura-bars');
        const notesCanvas = document.getElementById('cultura-notes-canvas');
        const notesCtx = notesCanvas.getContext('2d');
        let visualizerInterval = null;
        let notesAnimationId = null;
        let notesStopTimeout = null;
        let notesAnimating = false;
        let notesWidth = 0;
        let notesHeight = 0;
        let notesDpr = 1;
        const noteSymbols = ['♪', '♫', '♬'];
        const noteColors = ['#fbbf24', '#60a5fa', '#fde047'];
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const noteCount = prefersReducedMotion ? 8 : (window.innerWidth < 768 ? 14 : 20);

        const formatTime = (time) => {
            if (!Number.isFinite(time)) return '0:00';
            const minutes = Math.floor(time / 60);
            const seconds = Math.floor(time % 60);
            return `${minutes}:${seconds.toString().padStart(2, '0')}`;
        };

        for (let i = 0; i < 32; i += 1) {
            const bar = document.createElement('div');
            bar.className = 'w-1.5 rounded-full bg-gradient-to-t from-blue-600 to-yellow-400 transition-all duration-500 ease-out';
            bar.style.height = '20%';
            bar.style.opacity = '0';
            bar.style.transform = 'translateY(8px)';
            bar.style.transitionDelay = `${i * 18}ms`;
            bars.appendChild(bar);
        }

        const setBarsIdleState = () => {
            [...bars.children].forEach((bar) => {
                bar.style.height = '16%';
                bar.style.opacity = '0';
                bar.style.transform = 'translateY(8px)';
            });
        };

        const startVisualizer = () => {
            [...bars.children].forEach((bar, index) => {
                setTimeout(() => {
                    bar.style.opacity = '0.9';
                    bar.style.transform = 'translateY(0)';
                    bar.style.height = `${Math.random() * 35 + 22}%`;
                }, index * 22);
            });

            if (visualizerInterval) {
                clearInterval(visualizerInterval);
            }

            visualizerInterval = setInterval(() => {
                if (audio.paused) return;

                [...bars.children].forEach((bar) => {
                    bar.style.height = `${Math.random() * 78 + 12}%`;
                    bar.style.opacity = `${Math.random() * 0.28 + 0.72}`;
                });
            }, 180);
        };

        const stopVisualizer = () => {
            if (visualizerInterval) {
                clearInterval(visualizerInterval);
                visualizerInterval = null;
            }

            [...bars.children].forEach((bar, index) => {
                setTimeout(() => {
                    bar.style.height = '14%';
                    bar.style.opacity = '0';
                    bar.style.transform = 'translateY(8px)';
                }, index * 10);
            });
        };

        const resizeNotesCanvas = () => {
            notesWidth = window.innerWidth;
            notesHeight = window.innerHeight;
            notesDpr = Math.min(window.devicePixelRatio || 1, 1.5);

            notesCanvas.width = Math.floor(notesWidth * notesDpr);
            notesCanvas.height = Math.floor(notesHeight * notesDpr);
            notesCanvas.style.width = `${notesWidth}px`;
            notesCanvas.style.height = `${notesHeight}px`;

            notesCtx.setTransform(notesDpr, 0, 0, notesDpr, 0, 0);
        };

        class MusicNote {
            constructor(initial = true) {
                this.reset(initial);
            }

            reset(initial = false) {
                this.x = Math.random() * notesWidth;
                this.y = initial ? Math.random() * notesHeight : notesHeight + 40;
                this.size = 14 + Math.random() * 16;
                this.speed = 0.9 + Math.random() * 1.15;
                this.wave = Math.random() * Math.PI * 2;
                this.waveSpeed = 0.012 + Math.random() * 0.012;
                this.alpha = 0;
                this.symbol = noteSymbols[Math.floor(Math.random() * noteSymbols.length)];
                this.color = noteColors[Math.floor(Math.random() * noteColors.length)];
                this.maxAlpha = 0.5 + Math.random() * 0.25;
            }

            update(stepFactor = 1) {
                this.y -= this.speed * stepFactor;
                this.wave += this.waveSpeed * stepFactor;
                this.x += Math.sin(this.wave) * 0.42 * stepFactor;

                if (this.alpha < this.maxAlpha && this.y > notesHeight * 0.45) {
                    this.alpha += 0.015 * stepFactor;
                }

                if (this.y < notesHeight * 0.25) {
                    this.alpha -= 0.013 * stepFactor;
                }

                if (this.y < -70 || this.alpha <= 0) {
                    this.reset(false);
                }
            }

            draw() {
                notesCtx.save();
                notesCtx.translate(this.x, this.y);
                notesCtx.globalAlpha = Math.max(0, this.alpha);
                notesCtx.font = `${this.size}px serif`;
                notesCtx.textAlign = 'center';
                notesCtx.textBaseline = 'middle';
                notesCtx.fillStyle = this.color;
                notesCtx.fillText(this.symbol, 0, 0);
                notesCtx.restore();
            }
        }

        resizeNotesCanvas();
        window.addEventListener('resize', resizeNotesCanvas);

        const notesPool = Array.from({ length: noteCount }, () => new MusicNote(true));

        const animateNotes = () => {
            notesCtx.clearRect(0, 0, notesWidth, notesHeight);
            notesPool.forEach((note) => {
                note.update(1);
                note.draw();
            });
            notesAnimationId = requestAnimationFrame(animateNotes);
        };

        const startNotes = () => {
            notesCanvas.classList.remove('opacity-0');
            notesCanvas.classList.add('opacity-100');

            if (notesStopTimeout) {
                clearTimeout(notesStopTimeout);
                notesStopTimeout = null;
            }

            if (notesAnimating) {
                return;
            }

            notesAnimating = true;
            animateNotes();
        };

        const stopNotes = () => {
            notesCanvas.classList.remove('opacity-100');
            notesCanvas.classList.add('opacity-0');

            if (notesStopTimeout) {
                clearTimeout(notesStopTimeout);
            }

            notesStopTimeout = setTimeout(() => {
                if (notesAnimationId) {
                    cancelAnimationFrame(notesAnimationId);
                    notesAnimationId = null;
                }

                notesAnimating = false;
                notesCtx.clearRect(0, 0, notesWidth, notesHeight);
                notesPool.forEach((note) => note.reset(true));
            }, 320);
        };

        setBarsIdleState();

        playBtn.addEventListener('click', () => {
            if (audio.paused) {
                audio.play();
            } else {
                audio.pause();
            }
        });

        muteBtn.addEventListener('click', () => {
            audio.muted = !audio.muted;
            muteBtn.textContent = audio.muted ? '🔇' : '🔊';
        });

        audio.addEventListener('timeupdate', () => {
            const percent = (audio.currentTime / audio.duration) * 100 || 0;
            progressFill.style.width = `${percent}%`;
            currentEl.textContent = formatTime(audio.currentTime);
        });

        audio.addEventListener('pause', () => {
            playBtn.textContent = '▶';
            stopVisualizer();
            stopNotes();
        });

        audio.addEventListener('play', () => {
            playBtn.textContent = '⏸';
            startVisualizer();
            startNotes();
        });

        audio.addEventListener('ended', () => {
            playBtn.textContent = '▶';
            stopVisualizer();
            stopNotes();
        });

        audio.addEventListener('loadedmetadata', () => {
            durationEl.textContent = formatTime(audio.duration);
        });

        progress.addEventListener('click', (event) => {
            const rect = progress.getBoundingClientRect();
            const percent = (event.clientX - rect.left) / rect.width;
            audio.currentTime = percent * audio.duration;
        });
    </script>
@endsection

