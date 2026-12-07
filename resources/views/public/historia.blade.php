@extends('public.layout')

@section('title', 'Historia')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .sacred-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(2, 6, 23, 0.95));
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 1rem;
            overflow: hidden;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .sacred-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 35px rgba(2, 6, 23, .45);
        }

        .sacred-image {
            transition: transform .2s ease;
            transform-origin: center;
            cursor: zoom-in;
        }

        .sacred-image:active {
            transform: scale(1.08);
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
            border: 1px solid rgba(148, 163, 184, 0.2);
            background: #0f172a;
            color: #e2e8f0;
            box-shadow: 0 25px 70px rgba(2, 6, 23, .7);
            transform: translateY(15px) scale(.98);
            transition: transform .3s ease;
            overflow: hidden;
        }

        .map-overlay.open .map-modal {
            transform: translateY(0) scale(1);
        }

        .leaflet-container {
            background: #0b1220 !important;
        }
    </style>
@endpush

@section('content')
    <section class="bg-slate-950 text-white">
        <div class="max-w-6xl mx-auto px-6 py-14 space-y-10">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-bold">Historia y Lugares Sagrados</h1>
                <p class="mt-3 text-slate-300 max-w-3xl mx-auto">Explora sitios representativos del territorio. Al presionar en <strong>Mapa</strong> se despliega una ruta real por carretera desde 6975+2R Túquerres, con distancia y tiempo estimado.</p>
                <a href="{{ route('public.juegos') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-yellow-400 px-5 py-3 font-semibold text-slate-900 transition hover:bg-yellow-300 focus:outline-none focus:ring-4 focus:ring-yellow-200/70">
                    Conoce los juegos del Resguardo
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" id="sacred-grid"></div>
        </div>
    </section>

    <div class="map-overlay" id="mapOverlay" aria-hidden="true">
        <div class="map-modal">
            <div class="px-5 pt-5 pb-3 flex items-start justify-between">
                <div>
                    <h3 id="mapTitle" class="text-lg font-semibold">Cómo llegar</h3>
                    <p id="mapSubtitle" class="text-sm text-slate-400 mt-1">Cargando ruta...</p>
                </div>
                <button id="mapClose" class="h-8 w-8 rounded-full border border-slate-700 text-slate-300 hover:bg-red-500 hover:text-white hover:border-red-500">✕</button>
            </div>

            <div class="px-5 pb-3 text-sm text-slate-300">
                <span class="font-medium text-emerald-400" id="fromPoint">Yascual, Nariño</span>
                <span class="mx-2 text-slate-500">→</span>
                <span class="font-medium text-rose-400" id="toPoint">Destino</span>
            </div>

            <div class="mx-4 rounded-xl overflow-hidden border border-slate-700 relative">
                <div id="routeMap" class="h-64 w-full"></div>
                <div id="mapLoading" class="absolute inset-0 bg-slate-900/80 flex items-center justify-center text-sm text-slate-300">Cargando ruta real por calles...</div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-800"><div id="routeProgress" class="h-full w-0 bg-gradient-to-r from-emerald-400 to-amber-400 transition-all duration-75"></div></div>
            </div>

            <div class="grid grid-cols-3 gap-2 px-4 py-4 text-center">
                <div class="rounded-lg border border-slate-700 bg-slate-900/60 px-3 py-2">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400">Distancia</p>
                    <p id="chipDistance" class="font-semibold text-sm mt-1">—</p>
                </div>
                <div class="rounded-lg border border-slate-700 bg-slate-900/60 px-3 py-2">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400">Tiempo</p>
                    <p id="chipTime" class="font-semibold text-sm mt-1">—</p>
                </div>
                <div class="rounded-lg border border-slate-700 bg-slate-900/60 px-3 py-2">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400">Modo</p>
                    <p class="font-semibold text-sm mt-1">En auto</p>
                </div>
            </div>

            <div class="px-4 pb-5 grid grid-cols-2 gap-2">
                <button id="replayRoute" class="rounded-lg border border-slate-700 bg-slate-900/60 py-2.5 text-sm font-medium hover:bg-slate-800">▶ Ver ruta</button>
                <a id="openMaps" target="_blank" rel="noopener" class="rounded-lg bg-amber-400 text-slate-900 py-2.5 text-sm font-semibold text-center hover:brightness-110">Abrir en Maps</a>
            </div>
        </div>
    </div>




<div class="max-w-5xl mx-auto px-4 py-16">



    <div class="grid gap-6">

        @foreach($infos as $info)
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-xl p-6 shadow-md hover:shadow-lg transition">

                <!-- Título -->
                <h2 class="text-xl font-semibold text-teal-400 mb-2">
                    {{ ucfirst($info->key) }}
                </h2>

                <!-- Contenido -->
                <p class="text-gray-300 leading-relaxed">
                    {!! nl2br(e($info->content)) !!}
                </p>

            </div>
        @endforeach

    </div>
</div>


    
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const ORIGIN = { name: '6975+2R Túquerres, Nariño', lat: 1.0889, lng: -77.6181 };
        const SACRED_PLACES = [
            {
                id: 1,
                badge: 'Lugar Sagrado',
                name: 'El Paramo',
                desc: 'Territorio de memoria andina, con fuerte conexión espiritual y cultural para las comunidades de la región.',
                img: "{{ asset('storage/images/par.jpeg') }}",
                lat: 1.08878,
                lng: -77.61831,
                gmaps: 'https://www.google.com/maps/dir/1.21667,-77.6333/1.08878,-77.61831'
            },
            {
                id: 2,
                badge: 'Lugar Sagrado',
                name: 'Panesillo',
                desc: 'Espacio natural de alta montaña, reconocido como sitio de contemplación y respeto por su valor espiritual.',
                img: "{{ asset('storage/images/panecillo.jpg') }}",
                lat: 1.0945,
                lng: -77.705,
                gmaps: 'https://www.google.com/maps/dir/1.21667,-77.6333/1.0945,-77.705'
            },
            {
                id: 3,
                badge: 'Lugar Sagrado',
                name: 'Agua Rusia',
                desc: 'Lugar emblemático del sur de Nariño, visitado por su simbolismo cultural, espiritual e histórico.',
                img: "{{ asset('storage/images/' . rawurlencode('WhatsApp Image 2024-11-26 at 10.37.01 PM.jpeg')) }}",
                lat: 0.805,
                lng: -77.586,
                gmaps: 'https://www.google.com/maps/dir/1.21667,-77.6333/0.805,-77.586'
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
                    <span class="absolute left-3 top-3 rounded-full bg-amber-400 text-slate-900 text-xs font-semibold px-3 py-1">${place.badge}</span>
                </div>
                <div class="p-4 space-y-3">
                    <h2 class="text-lg font-semibold">${place.name}</h2>
                    <p class="text-sm text-slate-300">${place.desc}</p>
                    <button class="map-btn w-full rounded-lg border border-slate-700 bg-slate-900/50 py-2.5 text-sm font-medium hover:border-amber-400 hover:bg-amber-400/10" data-id="${place.id}">Mapa</button>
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

        function ensureMap() {
            if (map) {
                return;
            }

            map = L.map('routeMap', { zoomControl: false, attributionControl: false });
            L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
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
            mapTitle.textContent = place.name;
            mapSubtitle.textContent = `Desde ${ORIGIN.name}`;
            fromPoint.textContent = ORIGIN.name;
            toPoint.textContent = place.name;
            chipDistance.textContent = '…';
            chipTime.textContent = '…';
            openMaps.href = `https://www.google.com/maps/dir/${ORIGIN.lat},${ORIGIN.lng}/${place.lat},${place.lng}`;

            mapLoading.textContent = 'Cargando ruta real por calles...';
            mapLoading.style.display = 'flex';

            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';

            await new Promise(resolve => setTimeout(resolve, 120));

            ensureMap();
            map.invalidateSize();

            map.eachLayer(layer => {
                if (layer instanceof L.Marker || layer instanceof L.Polyline) {
                    map.removeLayer(layer);
                }
            });

            try {
                const { coords, distKm, mins } = await fetchOSRMRoute(ORIGIN.lat, ORIGIN.lng, place.lat, place.lng);
                currentCoords = coords;

                chipDistance.textContent = `${distKm} km`;
                chipTime.textContent = `${mins} min`;

                const startIcon = L.divIcon({ html: '<div style="width:22px;height:22px;border-radius:9999px;background:#34d399;border:2px solid #fff;color:#000;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">A</div>', className: '', iconSize: [22, 22], iconAnchor: [11, 11] });
                const endIcon = L.divIcon({ html: '<div style="width:22px;height:22px;border-radius:9999px;background:#f43f5e;border:2px solid #fff;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">B</div>', className: '', iconSize: [22, 22], iconAnchor: [11, 11] });

                L.marker([ORIGIN.lat, ORIGIN.lng], { icon: startIcon }).addTo(map).bindPopup(`<b>${ORIGIN.name}</b><br><small style="color:#94a3b8">Punto de inicio</small>`);
                L.marker([place.lat, place.lng], { icon: endIcon }).addTo(map).bindPopup(`<b>${place.name}</b><br><small style="color:#94a3b8">Destino</small>`).openPopup();

                map.fitBounds(L.latLngBounds(coords), { padding: [30, 30], animate: false });
                mapLoading.style.display = 'none';

                setTimeout(() => animateRoute(coords), 250);
            } catch (error) {
                mapLoading.innerHTML = '<span class="text-rose-400 px-4 text-center">No se pudo cargar la ruta. Verifica tu conexión a internet.</span>';
                console.error(error);
            }
        }

        function closeMapModal() {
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
