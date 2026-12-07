@extends('public.layout')

@section('title', 'Cultura')

@section('content')
    <canvas id="cultura-notes-canvas" class="fixed inset-0 pointer-events-none z-30 opacity-0 transition-opacity duration-300 ease-out"></canvas>

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 to-slate-900"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS1vcGFjaXR5PSIwLjAzIiBzdHJva2Utd2lkdGg9IjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JpZCkiLz48L3N2Zz4=')] opacity-40"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-10">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-black text-white mb-2">Nuestra Cultura</h1>
                <p class="text-base md:text-lg text-slate-300">Identidad, tradición y sabiduría ancestral</p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 lg:px-8 py-6 space-y-10">
        <div class="backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl p-6">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-yellow-400 rounded-2xl mb-4 shadow-2xl">🎵</div>
                <h2 class="text-3xl font-black text-white mb-2">Nuestro Himno</h2>
                <p class="text-sm text-slate-300">El canto que nos une como comunidad</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="backdrop-blur-xl bg-slate-900/60 border border-white/10 rounded-2xl p-5">
                        <h3 class="text-base font-bold text-white mb-3">Reproductor de audio</h3>
                        <audio id="cultura-audio" preload="metadata">
                            <source src="{{ asset('audio/audio.mp3') }}" type="audio/mpeg">
                        </audio>

                        <div class="h-24 bg-slate-950/70 rounded-xl border border-white/10 flex items-end gap-1 p-3 overflow-hidden" id="cultura-bars"></div>

                        <div class="mt-4">
                            <div class="h-2 bg-slate-800/60 rounded-full cursor-pointer" id="cultura-progress">
                                <div id="cultura-progress-fill" class="h-full bg-gradient-to-r from-blue-500 to-yellow-400 rounded-full" style="width: 0%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-slate-400 mt-2 font-mono">
                                <span id="cultura-current">0:00</span>
                                <span id="cultura-duration">0:00</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-center gap-4">
                            <button id="cultura-mute" class="px-3 py-2 rounded-lg bg-slate-800/70 text-slate-200">🔊</button>
                            <button id="cultura-play" class="px-5 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-yellow-400 text-white font-semibold">▶</button>
                        </div>

                        <div class="mt-4 text-xs text-slate-400">
                            Reemplaza el archivo en public/audio/audio.mp3
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-xl bg-slate-900/60 border border-white/10 rounded-2xl p-6">
                    <h3 class="text-2xl font-black text-white mb-3">Himno del Resguardo de Yascual</h3>
                    <div class="space-y-2 text-slate-100 text-sm leading-relaxed">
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
            <div class="backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-3">Nuestra Historia</h3>
                <p class="text-slate-300">El Resguardo de Yascual es una comunidad indígena con profundas raíces ancestrales en la región de Nariño. Durante generaciones, hemos preservado nuestras tradiciones, lengua y cosmovisión.</p>
            </div>
            <div class="backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-3">Territorio Sagrado</h3>
                <p class="text-slate-300">Nuestro territorio es mucho más que tierra; es el espacio donde convergen lo material y lo espiritual. Cada montaña, río y valle tiene un significado especial.</p>
            </div>
            <div class="backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-3">Tradiciones Vivas</h3>
                <p class="text-slate-300">Mantenemos vivas nuestras prácticas ancestrales: medicina tradicional, artesanías, ceremonias espirituales y cultivos tradicionales.</p>
            </div>
            <div class="backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-3">Lengua Ancestral</h3>
                <p class="text-slate-300">Nuestra lengua es el vehículo de nuestra identidad cultural. A través de ella transmitimos conocimientos, historias y valores que definen quiénes somos.</p>
            </div>
        </div>

        <div class="backdrop-blur-xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl p-6">
            <div class="mb-6">
                <h3 class="text-2xl font-black text-white mb-1.5">Eventos Culturales</h3>
                <p class="text-sm text-slate-300">Agenda cultural y encuentros comunitarios</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($events as $event)
                    @php
                        $cover = $event->images->first();
                        $startsAt = $event->starts_at ? \Illuminate\Support\Carbon::parse($event->starts_at) : null;
                        $endsAt = $event->ends_at ? \Illuminate\Support\Carbon::parse($event->ends_at) : null;
                    @endphp
                    <article class="group relative backdrop-blur-xl bg-slate-900/60 border border-white/10 rounded-2xl overflow-hidden hover:border-blue-500/50 transition-all hover:shadow-2xl hover:shadow-blue-500/20">
                        <div class="relative h-48 overflow-hidden">
                            @if ($cover)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($cover->file_path) }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                            @else
                                <div class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-500 text-3xl">📅</div>
                            @endif
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <h4 class="text-base font-bold text-white">{{ $event->title }}</h4>
                                <span class="text-xs px-3 py-1 bg-blue-600 text-white rounded-full font-semibold">Evento</span>
                            </div>

                            <p class="text-sm text-slate-300 line-clamp-3">{{ $event->description ?: 'Sin descripción disponible.' }}</p>

                            <div class="text-xs text-slate-400 space-y-1">
                                @if ($startsAt)
                                    <div>Inicio: {{ $startsAt->format('d/m/Y H:i') }}</div>
                                @endif
                                @if ($event->location)
                                    <div>Ubicación: {{ $event->location }}</div>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="lg:col-span-3 backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-12 text-center">
                        <div class="text-slate-700 text-5xl mb-4">🎉</div>
                        <h4 class="text-xl font-bold text-white mb-2">No hay eventos</h4>
                        <p class="text-slate-400 text-sm">Regresa pronto para conocer las próximas actividades.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="text-center backdrop-blur-xl bg-gradient-to-br from-blue-600/10 to-yellow-400/10 border border-white/10 rounded-2xl p-6">
            <p class="text-slate-200">"Nuestra cultura es el alma de nuestro pueblo. Cada tradición, cada canto, cada historia compartida fortalece nuestra identidad."</p>
            <p class="text-xs text-slate-400 mt-2">— Sabiduría ancestral de Yascual</p>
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

