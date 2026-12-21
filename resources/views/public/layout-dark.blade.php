<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="357x497" href="{{ asset('resguardo_de_yascual.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('resguardo_de_yascual.png') }}">
    <title>@yield('title', 'Documentos') · {{ config('app.name', 'Resguardo Indígena de Yascual') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-slate-100">
    <header class="backdrop-blur-xl bg-slate-900/80 border-b border-slate-700/60 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-24">
                <div class="flex items-center space-x-4">
                    <div class="relative group">
                        <div class="absolute inset-0 bg-blue-500 rounded-2xl blur-xl opacity-75 group-hover:opacity-100 transition"></div>
                        <div class="relative w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl flex items-center justify-center shadow-2xl overflow-hidden">
                            <img src="{{ asset('resguardo_de_yascual.png') }}" alt="Logo del Resguardo Indígena de Yascual" class="w-12 h-12 object-contain" />
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white">Cabildo Indígena de Yascual</h1>
                        <p class="text-sm text-yellow-400 font-medium">Nariño, Colombia</p>
                    </div>
                </div>

                <nav class="hidden md:flex items-center space-x-2 text-sm">
                    <a href="{{ route('public.inicio') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.inicio') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Inicio</a>
                    <a href="{{ route('public.cultura') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.cultura') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Cultura</a>
                    <a href="{{ route('public.historia') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.historia') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Historia</a>
                    <a href="{{ route('public.contactos') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.contactos') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Contactos</a>
                    <a href="{{ route('public.proyectos') }}" class="flex items-center gap-2 whitespace-nowrap px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.proyectos*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Autoridades</a>
                    <a href="{{ route('public.galeria') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.galeria') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Galería</a>
                    <a href="{{ route('public.pqrs') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.pqrs') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">PQRS</a>
                    <a href="{{ route('public.documentos') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold transition-all {{ request()->routeIs('public.documentos') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Dependencia</a>

                    <span class="mx-2 h-6 w-px bg-white/10"></span>
                    @auth
                        <div class="relative">
                            <button type="button" id="user-menu-button" class="flex items-center gap-3 px-4 py-2 rounded-xl bg-white/10 border border-white/10 hover:bg-white/20 transition">
                                <div class="h-8 w-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="text-left leading-tight">
                                    <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-slate-300">{{ auth()->user()->role?->name === 'super_admin' ? 'Super Administrador' : 'Administrador' }}</div>
                                </div>
                                <span class="text-slate-300">▾</span>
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
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-white/10 border border-white/10 hover:bg-white/20 transition">Ingresar</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <div class="pointer-events-none fixed inset-x-0 top-0 h-96 overflow-hidden">
        <div class="absolute left-0 top-10 h-72 w-72 rounded-full bg-cyan-400/15 blur-3xl"></div>
        <div class="absolute right-0 top-28 h-72 w-96 rounded-full bg-amber-400/10 blur-3xl"></div>
        <div class="absolute inset-x-0 top-40 mx-auto h-px w-4/5 bg-white/10 blur-sm"></div>
    </div>

    <main class="relative z-10">
        @yield('content')
    </main>
</body>
</html>
