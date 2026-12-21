<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
        @php
            $canonicalUrl = rtrim(config('app.url'), '/').request()->getPathInfo();
        @endphp
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" sizes="357x497" href="{{ asset('resguardo_de_yascual.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('resguardo_de_yascual.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('resguardo_de_yascual.png') }}">
        <title>@yield('meta_title', trim($__env->yieldContent('title', 'Inicio').' | Resguardo Indígena de Yascual'))</title>
        <meta name="description" content="@yield('meta_description', 'Sitio oficial del Resguardo Indígena de Yascual, en Nariño, Colombia. Consulta su historia, cultura, proyectos, eventos, documentos y servicios comunitarios.')">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="@yield('canonical_url', $canonicalUrl)">
        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:locale" content="es_CO">
        <meta property="og:site_name" content="Resguardo Indígena de Yascual">
        <meta property="og:title" content="@yield('meta_title', trim($__env->yieldContent('title', 'Inicio').' | Resguardo Indígena de Yascual'))">
        <meta property="og:description" content="@yield('meta_description', 'Sitio oficial del Resguardo Indígena de Yascual, en Nariño, Colombia. Consulta su historia, cultura, proyectos, eventos, documentos y servicios comunitarios.')">
        <meta property="og:url" content="@yield('canonical_url', $canonicalUrl)">
        <meta property="og:image" content="@yield('meta_image', asset('resguardo_de_yascual.png'))">
        <meta property="og:image:alt" content="@yield('meta_image_alt', 'Logo del Resguardo Indígena de Yascual')">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('meta_title', trim($__env->yieldContent('title', 'Inicio').' | Resguardo Indígena de Yascual'))">
        <meta name="twitter:description" content="@yield('meta_description', 'Sitio oficial del Resguardo Indígena de Yascual, en Nariño, Colombia. Consulta su historia, cultura, proyectos, eventos, documentos y servicios comunitarios.')">
        <meta name="twitter:image" content="@yield('meta_image', asset('resguardo_de_yascual.png'))">
        <meta name="twitter:image:alt" content="@yield('meta_image_alt', 'Logo del Resguardo Indígena de Yascual')">
        @php
            $organizationSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'Resguardo Indígena de Yascual',
                'url' => config('app.url'),
                'logo' => asset('resguardo_de_yascual.png'),
                'image' => asset('resguardo_de_yascual.png'),
                'description' => 'Organización indígena del territorio de Yascual, Nariño, Colombia.',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Yascual',
                    'addressRegion' => 'Nariño',
                    'addressCountry' => 'CO',
                ],
            ];
        @endphp
        <script type="application/ld+json">
            {!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
        <header class="sticky top-0 z-50 border-b border-slate-700/70 bg-slate-900/95 backdrop-blur-xl">
                <div class="w-full px-3 sm:px-6 lg:px-8">
                        <div class="flex min-h-20 items-center justify-between gap-3 sm:h-24">
                                <div class="flex min-w-0 items-center space-x-3">
                                        <div class="relative">
                                                <img src="{{ asset('resguardo_de_yascual.png') }}" alt="Logo del Resguardo Indígena de Yascual" class="h-11 w-11 shrink-0 object-contain sm:h-14 sm:w-14" />
                                        </div>
                                        <div class="min-w-0">
                                                <p class="max-w-[210px] text-sm font-bold leading-tight text-white sm:max-w-none sm:text-lg" style="text-shadow: 1px 1px 2px black;">Resguardo Indígena de Yascual</p>
                                        </div>
                                </div>

                                <nav class="hidden 2xl:flex items-center space-x-1 text-sm">
                                        <a href="{{ route('public.inicio') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.inicio') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">Inicio</a>
                                        <a href="{{ route('public.cultura') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.cultura') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">Cultura</a>
                                        <a href="{{ route('public.historia') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.historia') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">Historia</a>
                                        <a href="{{ route('public.contactos') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.contactos') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">Contactos</a>
                                        <a href="{{ route('public.proyectos') }}" class="flex items-center gap-2 whitespace-nowrap px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.proyectos*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">Autoridades</a>
                                        <a href="{{ route('public.galeria') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.galeria') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">Galería</a>
                                        <a href="{{ route('public.pqrs') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.pqrs') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">PQRS</a>
                                        <a href="{{ route('public.documentos') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.documentos') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" style="text-shadow: 1px 1px 2px black;">Documentos</a>
                                        <div class="relative">
                                                <button type="button" id="dependencies-button" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all text-slate-300 hover:text-white hover:bg-white/5" style="text-shadow: 1px 1px 2px black;">
                                                        Dependencias
                                                        <span class="text-xs">▾</span>
                                                </button>
                                                <div id="dependencies-menu" class="absolute left-0 mt-2 w-56 rounded-xl border border-white/10 bg-slate-900/95 backdrop-blur-xl shadow-xl hidden">
                                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-educacion']) }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-white/10">Secretaría de Educación</a>
                                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-general']) }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-white/10">Secretaría General</a>
                                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-agricultura']) }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-white/10">Secretaría de Agricultura</a>
                                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-planeacion']) }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-white/10">Secretaría de Planeación</a>
                                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-salud']) }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-white/10">Secretaría de Salud</a>
                                                </div>
                                        </div>

                                        <span class="mx-2 h-6 w-px bg-white/10"></span>
                                        @auth
                                                <div class="relative">
                                                        <button type="button" id="user-menu-button" class="flex items-center gap-3 px-4 py-2 rounded-xl bg-white/10 border border-white/10 hover:bg-white/20 transition">
                                                                <div class="h-8 w-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">
                                                                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                                                </div>
                                                                <div class="text-left leading-tight">
                                                                        <div class="text-sm font-semibold text-white" style="text-shadow: 1px 1px 2px black;">{{ auth()->user()->name }}</div>
                                                                        <div class="text-xs text-slate-300" style="text-shadow: 1px 1px 2px black;">{{ auth()->user()->role?->name === 'super_admin' ? 'Super Administrador' : 'Administrador' }}</div>
                                                                </div>
                                                                <span class="text-slate-300" style="text-shadow: 1px 1px 2px black;">▾</span>
                                                        </button>
                                                        <div id="user-menu" class="absolute right-0 mt-2 w-48 rounded-xl border border-white/10 bg-slate-900/95 backdrop-blur-xl shadow-xl hidden">
                                                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-white/10">Perfil</a>
                                                                <a href="{{ route('admin.panel') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-white/10">Panel</a>
                                                                <form method="POST" action="{{ route('logout') }}">
                                                                        @csrf
                                                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-300 hover:bg-white/10">Finalizar sesión</button>
                                                                </form>
                                                        </div>
                                                </div>
                                        @else
                                                <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-white/10 border border-white/10 hover:bg-white/20 transition" style="text-shadow: 1px 1px 2px black;">Ingresar</a>
                                                @if (Route::has('register'))
                                                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-yellow-400 text-slate-900 font-semibold">Registrarse</a>
                                                @endif
                                        @endauth
                                </nav>
                                <button type="button" id="mobile-menu-button" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/15 text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-amber-300 2xl:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Abrir menú de navegación">
                                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                                        </svg>
                                </button>
                        </div>
                        <nav id="mobile-menu" class="hidden border-t border-slate-700/70 pb-4 pt-3 2xl:hidden" aria-label="Navegación principal">
                                <div class="grid gap-1 sm:grid-cols-2">
                                        <a href="{{ route('public.inicio') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.inicio') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">Inicio</a>
                                        <a href="{{ route('public.cultura') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.cultura') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">Cultura</a>
                                        <a href="{{ route('public.historia') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.historia') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">Historia</a>
                                        <a href="{{ route('public.contactos') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.contactos') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">Contactos</a>
                                        <a href="{{ route('public.proyectos') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.proyectos*') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">Autoridades y comunidad</a>
                                        <a href="{{ route('public.galeria') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.galeria') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">Galería</a>
                                        <a href="{{ route('public.pqrs') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.pqrs') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">PQRS</a>
                                        <a href="{{ route('public.documentos') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('public.documentos') ? 'bg-blue-600 text-white' : 'text-slate-200 hover:bg-white/10' }}">Documentos</a>
                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-educacion']) }}" class="rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10">Secretaría de Educación</a>
                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-general']) }}" class="rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10">Secretaría General</a>
                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-agricultura']) }}" class="rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10">Secretaría de Agricultura</a>
                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-planeacion']) }}" class="rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10">Secretaría de Planeación</a>
                                        <a href="{{ route('public.documentos', ['category' => 'secretaria-salud']) }}" class="rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-white/10">Secretaría de Salud</a>
                                        @auth
                                                <a href="{{ route('profile.edit') }}" class="rounded-lg px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10">Perfil de {{ auth()->user()->name }}</a>
                                                <a href="{{ route('admin.panel') }}" class="rounded-lg px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10">Panel de administración</a>
                                                <form method="POST" action="{{ route('logout') }}" class="sm:col-span-2">
                                                        @csrf
                                                        <button type="submit" class="w-full rounded-lg px-4 py-3 text-left text-sm font-semibold text-red-200 hover:bg-white/10">Finalizar sesión</button>
                                                </form>
                                        @else
                                                <a href="{{ route('login') }}" class="rounded-lg px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10">Ingresar</a>
                                                @if (Route::has('register'))
                                                        <a href="{{ route('register') }}" class="rounded-lg px-4 py-3 text-sm font-semibold text-amber-200 hover:bg-white/10">Registrarse</a>
                                                @endif
                                        @endauth
                                </div>
                        </nav>
                </div>
        </header>

        <div class="pointer-events-none fixed inset-x-0 top-0 h-96 overflow-hidden" aria-hidden="true">
            <div class="absolute left-0 top-10 h-72 w-72 rounded-full bg-sky-600/5 blur-3xl"></div>
            <div class="absolute right-0 top-28 h-72 w-96 rounded-full bg-emerald-500/5 blur-3xl"></div>
        </div>

    <main class="relative z-10">
        @yield('content')
    </main>

<footer class="border-t border-slate-700/50 bg-slate-950/95">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-10 sm:px-8 lg:grid-cols-[1fr_0.8fr_1.2fr] lg:gap-12">
                <section>
                        <div class="flex items-center gap-3">
                                <img src="{{ asset('resguardo_de_yascual.png') }}" alt="Logo del Resguardo Indígena de Yascual" class="h-12 w-12 object-contain" loading="lazy">
                                <h2 class="text-base font-bold text-white">Resguardo Indígena de Yascual</h2>
                        </div>
                        <p class="mt-4 max-w-sm text-sm leading-6 text-slate-400">Este sitio fue creado para acercar a la comunidad a la información institucional, la memoria cultural y los servicios del Resguardo Indígena de Yascual.</p>
                        <p class="mt-4 text-sm text-slate-300">Yascual, Providencia · Nariño, Colombia</p>
                </section>

                <section>
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Contacto</h2>
                        <div class="mt-4 flex items-center gap-3">
                                <a href="{{ route('public.contactos') }}" aria-label="Contactos" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-700 text-slate-300 transition hover:border-blue-400 hover:text-white">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5A2.25 2.25 0 0 1 19.5 19.5h-15a2.25 2.25 0 0 1-2.25-2.25V6.75M21.75 6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-8.22 5.22a2.85 2.85 0 0 1-3.06 0L2.25 6.75" />
                                        </svg>
                                        <span class="sr-only">Contactos</span>
                                </a>
                                <a href="https://www.facebook.com/share/1CoddcVgeF/" target="_blank" rel="noopener noreferrer" aria-label="Visítanos en Facebook (se abre en una pestaña nueva)" title="Facebook" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-700 text-slate-300 transition hover:border-blue-400 hover:text-white">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M13.5 21v-8.2h2.8l.4-3.2h-3.2V7.5c0-.9.3-1.5 1.6-1.5h1.7V3.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.3v3.2h2.8V21h3.4Z" />
                                        </svg>
                                        <span class="sr-only">Facebook</span>
                                </a>
                        </div>
                </section>

                <section>
                        <div class="flex items-center justify-between gap-3">
                                <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Encuéntranos</h2>
                                <a href="https://maps.app.goo.gl/jAxsNotmG45KvdXx7" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-blue-300 transition hover:text-blue-200">Abrir mapa ↗</a>
                        </div>
                        <iframe
                                title="Mapa de Yascual, Providencia, Nariño"
                                src="https://maps.google.com/maps?q=Yascual%2C%20Providencia%2C%20Nari%C3%B1o&amp;z=13&amp;output=embed"
                                class="mt-4 h-44 w-full rounded-xl border border-slate-700 bg-slate-900"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen>
                        </iframe>
                </section>
        </div>
        <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                        <span>© {{ now()->year }} Cabildo Indígena de Yascual. Todos los derechos reservados.</span>
                        <a href="{{ route('public.pqrs') }}" class="transition hover:text-slate-300">Peticiones, quejas y sugerencias</a>
                </div>
        </div>
</footer>

    <script>
        const userMenuButton = document.getElementById('user-menu-button');
        const userMenu = document.getElementById('user-menu');
        const dependenciesButton = document.getElementById('dependencies-button');
        const dependenciesMenu = document.getElementById('dependencies-menu');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                const isOpen = mobileMenuButton.getAttribute('aria-expanded') === 'true';
                mobileMenuButton.setAttribute('aria-expanded', String(!isOpen));
                mobileMenuButton.setAttribute('aria-label', isOpen ? 'Abrir menú de navegación' : 'Cerrar menú de navegación');
                mobileMenu.classList.toggle('hidden', isOpen);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    mobileMenuButton.setAttribute('aria-expanded', 'false');
                    mobileMenuButton.setAttribute('aria-label', 'Abrir menú de navegación');
                    mobileMenu.classList.add('hidden');
                }
            });
        }

        if (userMenuButton && userMenu) {
            userMenuButton.addEventListener('click', (event) => {
                event.stopPropagation();
                userMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', (event) => {
                if (!userMenu.contains(event.target) && !userMenuButton.contains(event.target)) {
                    userMenu.classList.add('hidden');
                }
            });
        }

        if (dependenciesButton && dependenciesMenu) {
            dependenciesButton.addEventListener('click', (event) => {
                event.stopPropagation();
                dependenciesMenu.classList.toggle('hidden');
            });

            dependenciesMenu.addEventListener('click', (event) => {
                event.stopPropagation();
            });

            document.addEventListener('click', () => {
                dependenciesMenu.classList.add('hidden');
            });
        }
    </script>
        @stack('scripts')
</body>
</html>
