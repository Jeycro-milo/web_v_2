<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <title>@yield('title', 'Panel') · {{ config('app.name', 'Portal Cultural') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen">
        <!-- Header para móviles -->
        <header class="md:hidden bg-white border-b border-gray-200 sticky top-0 z-40">
            <div class="px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <button id="sidebar-toggle" class="p-2 hover:bg-gray-100 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-bold text-gray-900">Admin Panel</h1>
                    </div>
                </div>
                <span class="h-2 w-2 rounded-full bg-green-500"></span>
            </div>
        </header>

        <!-- Sidebar con overlay en móviles -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>
        
        <aside id="sidebar" class="fixed top-12 md:top-0 left-0 z-40 h-[calc(100vh-3rem)] md:h-screen w-64 bg-white border-r border-gray-200 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
            <div class="h-full flex flex-col">
                <div class="p-6 border-b border-gray-200 hidden md:block">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white text-xs font-semibold">ADMIN</div>
                        <div>
                            <h1 class="text-lg font-bold text-gray-900">Admin Panel</h1>
                            <p class="text-xs text-gray-600">Sistema de gestión</p>
                        </div>
                    </div>
                </div>

                <nav class="flex-1 p-4 space-y-1 overflow-y-auto text-sm">
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.panel') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.panel') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Panel</a>
                        <a href="{{ route('admin.document-categories') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.document-categories') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Categorías</a>
                        <a href="{{ route('admin.documents') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.documents') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Documentos</a>
                        <a href="{{ route('admin.events') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.events') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Eventos</a>
                        <a href="{{ route('admin.images') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.images') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Imágenes</a>
                        <a href="{{ route('admin.contacts.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.contacts.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Contactos</a>
                        <a href="{{ route('admin.project-albums.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.project-albums.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Autoridades y comunidad</a>
                        <a href="{{ route('admin.carousels.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.carousels.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Carruseles</a>
                        <a href="{{ route('admin.pqrs.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.pqrs.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">PQRS</a>
                        <a href="{{ route('admin.cultural-info.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.cultural-info.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Info cultural</a>
                    @else
                        <a href="{{ route('panel.categories') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('panel.categories') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Categorías</a>
                        <a href="{{ route('panel.documents') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('panel.documents') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Documentos</a>
                        <a href="{{ route('panel.images') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('panel.images') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Imágenes</a>
                    @endif

                    @if(auth()->user()?->isSuperAdmin())
                        <div class="pt-4 mt-4 border-t border-gray-200">
                            <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Super Admin</p>
                            <a href="{{ route('admin.users.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.users*') ? 'bg-purple-50 text-purple-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Usuarios</a>
                            <a href="{{ route('admin.audit-logs') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('admin.audit-logs*') ? 'bg-purple-50 text-purple-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">Auditoría</a>
                        </div>
                    @endif
                </nav>

                <div class="p-4 border-t border-gray-200">
                    <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-600 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="md:ml-64">
            <header class="hidden md:block bg-white border-b border-gray-200 sticky top-0 z-30">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="text-sm text-gray-600">Panel administrativo</div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('public.inicio') }}" class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-700 hover:bg-gray-50">Inicio</a>
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        <span class="text-xs text-gray-500">En línea</span>
                    </div>
                </div>
            </header>

            <main class="p-4 md:p-6 space-y-6">
                @if (session('status'))
                    <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        sidebarToggle?.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Cerrar sidebar al hacer clic en un enlace
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
