@extends('public.layout')

@section('title', 'Historia')
@section('meta_title', 'Historia del Resguardo Indígena de Yascual')
@section('meta_description', 'Conoce la historia, las autoridades tradicionales y los lugares sagrados del Resguardo Indígena de Yascual en Nariño.')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .sacred-card {
            position: relative;
            background: #fffaf0;
            border: 1px solid #e8ddc8;
            color: #0f172a;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .sacred-card::before {
            position: absolute;
            inset: 0 0 auto;
            height: 3px;
            background: linear-gradient(90deg, #1d4ed8, #d6a64f, #15803d);
            content: '';
            z-index: 1;
        }

        .sacred-card:hover {
            transform: translateY(-5px);
            border-color: #d7c49f;
            box-shadow: 0 20px 36px rgba(15, 23, 42, .14);
        }

        .sacred-image {
            transition: transform .45s ease;
            transform-origin: center;
            cursor: zoom-in;
        }

        .sacred-card:hover .sacred-image {
            transform: scale(1.04);
        }

        .sacred-image:active {
            transform: scale(1.08);
        }

        .history-info-card {
            border: 1px solid #e8ddc8;
            border-radius: 1rem;
            background: #fffaf0;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .map-overlay {
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, .78);
            backdrop-filter: blur(6px);
            z-index: 60;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease;
        }

        .map-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .map-modal {
            width: 100%;
            max-width: 34rem;
            border-radius: 1rem;
            border: 1px solid #e8ddc8;
            background: #fffaf0;
            color: #0f172a;
            box-shadow: 0 25px 70px rgba(2, 6, 23, .35);
            transform: translateY(15px) scale(.98);
            transition: transform .3s ease;
            overflow: hidden;
        }

        .map-overlay.open .map-modal {
            transform: translateY(0) scale(1);
        }

        .leaflet-container {
            background: #e9e1d3 !important;
        }
    </style>
@endpush

@section('content')
    <section class="relative overflow-hidden border-b border-[#e5d9c3] bg-gradient-to-b from-[#eee3cf] via-[#f5efe3] to-[#eee9dd] text-slate-900">
        <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-emerald-200/30 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-20 h-80 w-80 rounded-full bg-amber-200/50 blur-3xl" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl space-y-9 px-6 py-12 md:py-14">
            <header class="mx-auto max-w-3xl text-center">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.22em] text-blue-800">Memoria · Territorio · Identidad</p>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 md:text-4xl">Historia y lugares sagrados</h1>
                <div class="mx-auto mt-4 h-1 w-20 rounded-full bg-gradient-to-r from-blue-700 via-amber-500 to-emerald-700"></div>
            </header>

            <div class="rounded-[1.75rem] border border-[#e5d9c3] bg-[#f9f4e9]/90 p-4 shadow-[0_18px_50px_rgba(76,58,32,0.10)] backdrop-blur-sm sm:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-lg" aria-hidden="true">⌖</span>
                    <div>
                        <h2 class="font-bold text-slate-900">Lugares para recordar y visitar</h2>
                        <p class="text-sm text-slate-500">Selecciona un lugar para ver la ruta.</p>
                    </div>
                </div>
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" id="sacred-grid"></div>
            </div>
        </div>
    </section>

    <div class="map-overlay" id="mapOverlay" aria-hidden="true">
        <div class="map-modal">
            <div class="px-5 pt-5 pb-3 flex items-start justify-between">
                <div>
                    <h3 id="mapTitle" class="text-lg font-semibold">Cómo llegar</h3>
                    <p id="mapSubtitle" class="mt-1 text-sm text-slate-500">Cargando ruta...</p>
                </div>
                <button id="mapClose" class="h-8 w-8 rounded-full border border-slate-300 text-slate-600 hover:border-red-500 hover:bg-red-500 hover:text-white">✕</button>
            </div>

            <div class="px-5 pb-3 text-sm text-slate-600">
                <span class="font-medium text-emerald-700" id="fromPoint">Tu ubicación actual</span>
                <span class="mx-2 text-slate-500">→</span>
                <span class="font-medium text-rose-600" id="toPoint">Destino</span>
            </div>
            <p class="px-5 pb-3 text-xs leading-5 text-slate-500">Para trazar la ruta se solicitará tu ubicación y se enviará a OSRM para calcular el recorrido.</p>

            <div class="relative mx-4 overflow-hidden rounded-xl border border-slate-300">
                <div id="routeMap" class="h-64 w-full"></div>
                <div id="mapLoading" class="absolute inset-0 flex items-center justify-center bg-[#fffaf0]/95 text-sm text-slate-700">Cargando ruta real por calles...</div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-200"><div id="routeProgress" class="h-full w-0 bg-gradient-to-r from-blue-600 to-amber-400 transition-all duration-75"></div></div>
            </div>

            <div class="grid grid-cols-3 gap-2 px-4 py-4 text-center">
                <div class="rounded-lg border border-[#e8ddc8] bg-[#f8f3e8] px-3 py-2">
                    <p class="text-[11px] uppercase tracking-wider text-slate-500">Distancia</p>
                    <p id="chipDistance" class="font-semibold text-sm mt-1">—</p>
                </div>
                <div class="rounded-lg border border-[#e8ddc8] bg-[#f8f3e8] px-3 py-2">
                    <p class="text-[11px] uppercase tracking-wider text-slate-500">Tiempo</p>
                    <p id="chipTime" class="font-semibold text-sm mt-1">—</p>
                </div>
                <div class="rounded-lg border border-[#e8ddc8] bg-[#f8f3e8] px-3 py-2">
                    <p class="text-[11px] uppercase tracking-wider text-slate-500">Modo</p>
                    <p class="font-semibold text-sm mt-1">En auto</p>
                </div>
            </div>

            <div class="px-4 pb-5 grid grid-cols-2 gap-2">
                <button id="replayRoute" class="rounded-lg border border-slate-300 bg-slate-50 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">▶ Ver ruta</button>
                <a id="openMaps" target="_blank" rel="noopener" class="rounded-lg bg-amber-400 text-slate-900 py-2.5 text-sm font-semibold text-center hover:brightness-110">Abrir en Maps</a>
            </div>
        </div>
    </div>




    @if ($infos->isNotEmpty())
        <section class="border-t border-[#e5d9c3] bg-[#f5efe3]">
            <div class="mx-auto max-w-5xl px-6 py-12 md:py-16">
                <header class="mb-7">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-800">Nuestra memoria</p>
                    <h2 class="mt-2 text-2xl font-black text-slate-900 md:text-3xl">Historia del Resguardo</h2>
                    <p class="mt-2 max-w-2xl leading-6 text-slate-600">Relatos e información compartidos por nuestra comunidad.</p>
                </header>
                <div class="grid gap-5">
                    @foreach($infos as $info)
                        <article class="history-info-card p-5 sm:p-6">
                            <h3 class="mb-2 text-lg font-bold text-slate-900">{{ ucfirst($info->key) }}</h3>
                            <p class="leading-relaxed text-slate-600">{!! nl2br(e($info->content)) !!}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const SACRED_PLACES = [
            {
                id: 1,
                badge: 'Lugar Sagrado',
                name: 'El Paramo',
                desc: 'Territorio de memoria andina, con fuerte conexión espiritual y cultural para las comunidades de la región.',
                img: "{{ asset('storage/images/par.jpeg') }}",
                lat: 1.08878,
                lng: -77.61831
            },
            {
                id: 2,
                badge: 'Lugar Sagrado',
                name: 'Panesillo',
                desc: 'Espacio natural de alta montaña, reconocido como sitio de contemplación y respeto por su valor espiritual.',
                img: "{{ asset('storage/images/panecillo.jpg') }}",
                lat: 1.2121688,
                lng: -77.6398008
            },
            {
                id: 3,
                badge: 'Lugar Sagrado',
                name: 'Agua Rusia',
                desc: 'Lugar emblemático del sur de Nariño, visitado por su simbolismo cultural, espiritual e histórico.',
                img: "{{ asset('storage/images/' . rawurlencode('WhatsApp Image 2024-11-26 at 10.37.01 PM.jpeg')) }}",
                address: 'Corregimiento de Yascual, Nariño',
                lat: 1.21665,
                lng: -77.63328
            }
        ];

        const grid = document.getElementById('sacred-grid');
        SACRED_PLACES.forEach(place => {
            const card = document.createElement('article');
            card.className = 'sacred-card';
            card.innerHTML = `
                <div class="relative h-44 overflow-hidden">
                    <img src="${place.img}" alt="${place.name}" class="sacred-image h-full w-full object-cover" loading="lazy"
                        onerror="this.src='https://placehold.co/700x420/0f172a/94a3b8?text=${encodeURIComponent(place.name)}'" />
                    <span class="absolute left-3 top-3 rounded-full border border-white/70 bg-amber-300 px-3 py-1 text-xs font-bold text-slate-900 shadow-sm">${place.badge}</span>
                </div>
                <div class="p-4 space-y-3">
                    <h2 class="text-lg font-semibold">${place.name}</h2>
                    <p class="text-sm text-slate-600">${place.desc}</p>
                    ${place.address ? `<p class="text-xs font-semibold text-slate-500">${place.address}</p>` : ''}
                    <button class="map-btn w-full rounded-lg bg-blue-800 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-900 focus:outline-none focus:ring-4 focus:ring-blue-200" data-id="${place.id}">Ver ruta <span aria-hidden="true">→</span></button>
                </div>
            `;
            grid.appendChild(card);
        });

        const overlay = document.getElementById('mapOverlay');
        const closeButton = document.getElementById('mapClose');
        const mapLoading = document.getElementById('mapLoading');
        const routeProgress = document.getElementById('routeProgress');
        const chipDistance = document.getElementById('chipDistance');
        const chipTime = document.getElementById('chipTime');
        const mapTitle = document.getElementById('mapTitle');
        const mapSubtitle = document.getElementById('mapSubtitle');
        const fromPoint = document.getElementById('fromPoint');
        const toPoint = document.getElementById('toPoint');
        const openMaps = document.getElementById('openMaps');

        let map = null;
        let aniFrame = null;
        let currentCoords = [];
        let activeRouteRequest = 0;

        function ensureMap() {
            if (map) {
                return;
            }

            map = L.map('routeMap', { zoomControl: false, attributionControl: false });
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                maxZoom: 19,
                subdomains: 'abcd'
            }).addTo(map);
            L.control.zoom({ position: 'bottomright' }).addTo(map);
        }

        async function fetchOSRMRoute(fromLat, fromLng, toLat, toLng) {
            const url = `https://router.project-osrm.org/route/v1/driving/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson`;
            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('OSRM request failed');
            }

            const data = await response.json();
            if (data.code !== 'Ok' || !data.routes?.length) {
                throw new Error('No route');
            }

            const route = data.routes[0];
            const coords = route.geometry.coordinates.map(coord => [coord[1], coord[0]]);
            return {
                coords,
                distKm: (route.distance / 1000).toFixed(1),
                mins: Math.round(route.duration / 60)
            };
        }

        function getCurrentLocation() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) {
                    reject(new Error('Tu navegador no permite obtener la ubicación. Usa un navegador compatible para trazar la ruta.'));
                    return;
                }

                navigator.geolocation.getCurrentPosition(
                    ({ coords }) => resolve({
                        name: 'Tu ubicación actual',
                        lat: coords.latitude,
                        lng: coords.longitude
                    }),
                    (error) => {
                        const messages = {
                            1: 'No se autorizó el acceso a tu ubicación. Permítelo en el navegador para trazar la ruta.',
                            2: 'No se pudo determinar tu ubicación. Inténtalo de nuevo en un momento.',
                            3: 'La ubicación tardó demasiado en responder. Inténtalo de nuevo.'
                        };

                        reject(new Error(messages[error.code] || 'No se pudo obtener tu ubicación.'));
                    },
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 60000 }
                );
            });
        }

        function animateRoute(coords) {
            if (!map || !coords.length) {
                return;
            }

            if (aniFrame) {
                cancelAnimationFrame(aniFrame);
            }

            map.eachLayer(layer => {
                if (layer instanceof L.Polyline) {
                    map.removeLayer(layer);
                }
            });

            routeProgress.style.width = '0%';

            L.polyline(coords, {
                color: 'rgba(255,255,255,0.08)',
                weight: 6,
                lineCap: 'round',
                lineJoin: 'round'
            }).addTo(map);

            const line = L.polyline([], {
                color: '#34d399',
                weight: 5,
                lineCap: 'round',
                lineJoin: 'round'
            }).addTo(map);

            const dotIcon = L.divIcon({
                html: '<div style="width:14px;height:14px;background:#34d399;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 4px rgba(52,211,153,.24),0 0 12px rgba(52,211,153,.5);"></div>',
                className: '',
                iconSize: [14, 14],
                iconAnchor: [7, 7]
            });

            const dot = L.marker(coords[0], { icon: dotIcon, zIndexOffset: 900 }).addTo(map);
            let index = 0;
            const total = coords.length;
            const speed = Math.max(1, Math.floor(total / 150));

            function step() {
                if (index >= total) {
                    routeProgress.style.width = '100%';
                    map.removeLayer(dot);
                    return;
                }

                for (let count = 0; count < speed && index < total; count++, index++) {
                    line.addLatLng(coords[index]);
                }

                dot.setLatLng(coords[Math.min(index, total - 1)]);
                routeProgress.style.width = `${(index / total) * 100}%`;
                aniFrame = requestAnimationFrame(step);
            }

            step();
        }

        async function openMapModal(place) {
            const requestId = ++activeRouteRequest;
            mapTitle.textContent = place.name;
            mapSubtitle.textContent = 'Solicitando permiso para usar tu ubicación...';
            fromPoint.textContent = 'Tu ubicación actual';
            toPoint.textContent = place.name;
            chipDistance.textContent = '…';
            chipTime.textContent = '…';
            openMaps.removeAttribute('href');

            mapLoading.textContent = 'Obteniendo tu ubicación...';
            mapLoading.style.display = 'flex';

            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';

            await new Promise(resolve => setTimeout(resolve, 120));
            if (requestId !== activeRouteRequest) {
                return;
            }

            let origin;
            try {
                origin = await getCurrentLocation();
            } catch (error) {
                if (requestId !== activeRouteRequest) {
                    return;
                }

                mapSubtitle.textContent = 'No se pudo obtener la ubicación.';
                mapLoading.textContent = error.message;
                console.error(error);
                return;
            }
            if (requestId !== activeRouteRequest) {
                return;
            }

            mapSubtitle.textContent = `Desde ${origin.name}`;
            fromPoint.textContent = origin.name;
            openMaps.href = `https://www.google.com/maps/dir/?api=1&origin=${origin.lat},${origin.lng}&destination=${encodeURIComponent(place.address || `${place.lat},${place.lng}`)}&travelmode=driving`;

            ensureMap();
            map.invalidateSize();

            map.eachLayer(layer => {
                if (layer instanceof L.Marker || layer instanceof L.Polyline) {
                    map.removeLayer(layer);
                }
            });

            try {
                const { coords, distKm, mins } = await fetchOSRMRoute(origin.lat, origin.lng, place.lat, place.lng);
                if (requestId !== activeRouteRequest) {
                    return;
                }

                currentCoords = coords;

                chipDistance.textContent = `${distKm} km`;
                chipTime.textContent = `${mins} min`;

                const startIcon = L.divIcon({ html: '<div style="width:22px;height:22px;border-radius:9999px;background:#34d399;border:2px solid #fff;color:#000;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">A</div>', className: '', iconSize: [22, 22], iconAnchor: [11, 11] });
                const endIcon = L.divIcon({ html: '<div style="width:22px;height:22px;border-radius:9999px;background:#f43f5e;border:2px solid #fff;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">B</div>', className: '', iconSize: [22, 22], iconAnchor: [11, 11] });

                L.marker([origin.lat, origin.lng], { icon: startIcon }).addTo(map).bindPopup(`<b>${origin.name}</b><br><small style="color:#64748b">Punto de inicio</small>`);
                L.marker([place.lat, place.lng], { icon: endIcon }).addTo(map).bindPopup(`<b>${place.name}</b><br><small style="color:#94a3b8">Destino</small>`).openPopup();

                map.fitBounds(L.latLngBounds(coords), { padding: [30, 30], animate: false });
                mapLoading.style.display = 'none';

                setTimeout(() => {
                    if (requestId === activeRouteRequest && overlay.classList.contains('open')) {
                        animateRoute(coords);
                    }
                }, 250);
            } catch (error) {
                if (requestId !== activeRouteRequest) {
                    return;
                }

                mapLoading.textContent = 'No se pudo calcular la ruta. Verifica tu conexión e inténtalo de nuevo.';
                console.error(error);
            }
        }

        function closeMapModal() {
            activeRouteRequest++;
            overlay.classList.remove('open');
            document.body.style.overflow = '';
            routeProgress.style.width = '0%';

            if (aniFrame) {
                cancelAnimationFrame(aniFrame);
            }
        }

        document.addEventListener('click', event => {
            const button = event.target.closest('.map-btn');
            if (!button) {
                return;
            }

            const place = SACRED_PLACES.find(item => item.id === Number(button.dataset.id));
            if (place) {
                openMapModal(place);
            }
        });

        document.getElementById('replayRoute').addEventListener('click', () => {
            if (currentCoords.length) {
                routeProgress.style.width = '0%';
                animateRoute(currentCoords);
            }
        });

        closeButton.addEventListener('click', closeMapModal);
        overlay.addEventListener('click', event => {
            if (event.target.id === 'mapOverlay') {
                closeMapModal();
            }
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeMapModal();
            }
        });
    </script>
@endpush
