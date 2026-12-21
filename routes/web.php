<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ProjectAlbumController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CulturalInfoController;
use App\Http\Controllers\DocumentCategoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\PqrsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Models\DocumentCategory;
use App\Models\AuditLog;
use App\Models\Contact;
use App\Models\Document;
use App\Models\Event;
use App\Models\Image;
use App\Models\ProjectAlbum;
use App\Models\Pqrs;
use App\Models\User;
use App\Models\CulturalInfo;
use App\Models\Carousel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $now = now();

    return view('public.inicio', [
        'events' => Event::query()
            ->with('images')
            ->where('starts_at', '>=', $now)
            ->orderBy('starts_at')
            ->take(10)
            ->get(),
        'carousel' => Carousel::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', $now);
            })
            ->whereHas('items')
            ->with('items')
            ->latest('starts_at')
            ->latest('id')
            ->first(),
    ]);
})->name('public.inicio');

Route::get('/historia', function () {
    return view('public.historia', [
        'infos' => CulturalInfo::query()->orderBy('key')->get(),
    ]);
})->name('public.historia');

Route::get('/cultura', function () {
    return view('public.cultura', [
        'events' => Event::query()->with('images')->latest()->get(),
    ]);
})->name('public.cultura');

Route::get('/contactos', function () {
    return view('public.contactos', [
        'contactos' => Contact::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(),
    ]);
})->name('public.contactos');

Route::get('/galeria', function () {
    $search = request('q');
    $eventId = request('event');

    $imagesQuery = Image::query()->with('event');

    if ($search) {
        $imagesQuery->where(function ($query) use ($search) {
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($eventId) {
        $imagesQuery->where('event_id', $eventId);
    }

    return view('public.galeria', [
        'images' => $imagesQuery->latest()->take(12)->get(),
        'events' => Event::query()->latest()->get(),
        'selectedEvent' => $eventId,
        'search' => $search,
    ]);
})->name('public.galeria');

Route::get('/proyectos', function () {
    $projectImages = Cache::remember('public.proyectos.images', 300, function () {
        return Image::query()
            ->select(['id', 'file_path', 'title', 'created_at'])
            ->whereHas('event', function ($query) {
                $query->where('title', 'like', '%Proyecto%')
                    ->orWhere('title', 'like', '%Proyectos%');
            })
            ->latest()
            ->take(6)
            ->get();
    });
    $now = now();
    $albums = ProjectAlbum::query()
        ->visibleAt($now)
        ->with('images')
        ->orderByDesc('starts_at')
        ->orderByDesc('year')
        ->get();
    $currentAlbumId = ProjectAlbum::currentAt($now)?->id;
    $currentAlbum = $albums->firstWhere('id', $currentAlbumId);
    $archivedAlbums = $albums
        ->reject(fn (ProjectAlbum $album) => $album->id === $currentAlbumId)
        ->values();

    return view('public.proyectos', [
        'heroImage' => $projectImages->first(),
        'currentAlbum' => $currentAlbum,
        'projectAlbums' => $archivedAlbums,
    ]);
})->name('public.proyectos');

Route::get('/proyectos/{year}', function (int $year) {
    $album = ProjectAlbum::query()
        ->visibleAt()
        ->with('images')
        ->where('year', $year)
        ->firstOrFail();

    return view('public.proyectos-album', [
        'album' => $album,
    ]);
})->whereNumber('year')->name('public.proyectos.album');

Route::get('/sitemap.xml', SitemapController::class)->name('public.sitemap');

Route::redirect('/eventos', '/cultura', 301);

Route::get('/eventos/{event}/{slug?}', [PublicEventController::class, 'show'])
    ->whereNumber('event')
    ->name('public.events.show');

Route::get('/documentos', function () {
    $search = request('q');
    $categoryId = request('category');

    $documentsQuery = Document::query()->with('category');

    if ($search) {
        $documentsQuery->where(function ($query) use ($search) {
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($categoryId) {
        $documentsQuery->where('document_category_id', $categoryId);
    }

    return view('public.documentos', [
        'documents' => $documentsQuery->latest()->take(12)->get(),
        'categories' => DocumentCategory::query()->withCount('documents')->orderBy('name')->get(),
        'totalDocuments' => Document::query()->count(),
        'selectedCategory' => $categoryId,
        'search' => $search,
    ]);
})->name('public.documentos');

Route::get('/pqrs', function () {
    return view('public.pqrs');
})->name('public.pqrs');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.panel');
    }

    return redirect()->route('public.inicio');
})->middleware(['auth', 'active'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/pqrs', [PqrsController::class, 'store'])->name('pqrs.store.public');
Route::get('/documentos/{id}/descargar', [DocumentController::class, 'download'])->name('documents.download.public');

Route::middleware(['auth', 'role:admin,super_admin', 'active'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/carruseles', [CarouselController::class, 'index'])->name('admin.carousels.index');
    Route::post('/admin/carruseles', [CarouselController::class, 'store'])->name('admin.carousels.store');
    Route::patch('/admin/carruseles/{carousel}/toggle', [CarouselController::class, 'toggle'])->name('admin.carousels.toggle');
    Route::patch('/admin/carruseles/{carousel}/schedule', [CarouselController::class, 'updateSchedule'])->name('admin.carousels.schedule');
    Route::delete('/admin/carruseles/{carousel}', [CarouselController::class, 'destroy'])->name('admin.carousels.destroy');
    Route::resource('admin/contacts', ContactController::class)
        ->only(['index', 'store', 'update'])
        ->names('admin.contacts');
    Route::get('/admin/albumes-comunidad', [ProjectAlbumController::class, 'index'])->name('admin.project-albums.index');
    Route::post('/admin/albumes-comunidad', [ProjectAlbumController::class, 'store'])->name('admin.project-albums.store');
    Route::put('/admin/albumes-comunidad/{projectAlbum}', [ProjectAlbumController::class, 'update'])->name('admin.project-albums.update');
    Route::delete('/admin/albumes-comunidad/{projectAlbum}', [ProjectAlbumController::class, 'destroy'])->name('admin.project-albums.destroy');

    Route::get('/admin/panel', function () {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'documents' => Document::query()->count(),
                'events' => Event::query()->count(),
                'pqrs' => Pqrs::query()->count(),
            ],
            'recentLogs' => AuditLog::query()
                ->with('user.role')
                ->latest()
                ->take(6)
                ->get(),
        ]);
    })->name('admin.panel');

    Route::get('/admin/categorias', function () {
        return view('admin.document-categories', [
            'categories' => DocumentCategory::query()->withCount('documents')->latest()->get(),
        ]);
    })->name('admin.document-categories');

    Route::get('/admin/documentos', function () {
        return view('admin.documents', [
            'documents' => Document::query()->with('category')->latest()->take(10)->get(),
            'categories' => DocumentCategory::query()->latest()->get(),
        ]);
    })->name('admin.documents');

    Route::get('/admin/eventos', function () {
        return view('admin.events', [
            'events' => Event::query()->latest()->get(),
        ]);
    })->name('admin.events');

    Route::get('/admin/imagenes', function () {
        return view('admin.images', [
            'images' => Image::query()->latest()->take(9)->get(),
            'events' => Event::query()->latest()->get(),
        ]);
    })->name('admin.images');

    Route::resource('admin/pqrs', PqrsController::class)
        ->except(['create', 'edit', 'store'])
        ->names('admin.pqrs');
    Route::resource('admin/cultural-info', CulturalInfoController::class)
        ->except(['create', 'edit'])
        ->names('admin.cultural-info');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('document-categories', DocumentCategoryController::class)->except(['create', 'edit']);
    Route::resource('documents', DocumentController::class)->except(['create', 'edit']);
    Route::resource('images', ImageController::class)->except(['create', 'edit']);
    Route::resource('events', EventController::class)->except(['create', 'edit']);

    Route::get('/panel/categorias', function () {
        return view('panel.categories', [
            'categories' => DocumentCategory::query()->latest()->get(),
        ]);
    })->name('panel.categories');

    Route::get('/panel/documentos', function () {
        return view('panel.documents', [
            'documents' => Document::query()->latest()->take(10)->get(),
            'categories' => DocumentCategory::query()->latest()->get(),
        ]);
    })->name('panel.documents');

    Route::get('/panel/imagenes', function () {
        return view('panel.images', [
            'images' => Image::query()->latest()->take(9)->get(),
            'events' => Event::query()->latest()->get(),
        ]);
    })->name('panel.images');
});

Route::middleware(['auth', 'super_admin'])->group(function () {
    Route::post('/documents/{id}/restore', [DocumentController::class, 'restore'])->name('documents.restore');
    Route::delete('/documents/{id}/force-delete', [DocumentController::class, 'forceDelete'])->name('documents.force-delete');

    Route::post('/images/{id}/restore', [ImageController::class, 'restore'])->name('images.restore');
    Route::delete('/images/{id}/force-delete', [ImageController::class, 'forceDelete'])->name('images.force-delete');

    Route::post('/events/{id}/restore', [EventController::class, 'restore'])->name('events.restore');
    Route::delete('/events/{id}/force-delete', [EventController::class, 'forceDelete'])->name('events.force-delete');


    Route::resource('admin/users', UserManagementController::class)->only(['index', 'show', 'update'])->names('admin.users');
    Route::put('admin/users/{user}/permissions', [UserManagementController::class, 'updatePermissions'])->name('admin.users.permissions.update');
    Route::post('admin/pending-users/{pending}/generate-code', [UserManagementController::class, 'generateCode'])->name('admin.pending-users.generate-code');
    
// 👇 NUEVAS RUTAS PARA EDITAR INFO Y PASSWORD
Route::get('admin/users/{user}/edit', [UserManagementController::class, 'edit'])
    ->name('admin.users.edit');

Route::put('admin/users/{user}/update-info', [UserManagementController::class, 'updateInfo'])
    ->name('admin.users.update.info');


    Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit-logs.index');
    Route::get('/admin/audit-logs/{id}', [AuditLogController::class, 'show'])->name('admin.audit-logs.show');

    Route::get('/admin/auditoria', function () {
        return view('admin.audit-logs', [
            'logs' => \App\Models\AuditLog::query()
                ->with('user.role')
                ->latest()
                ->take(200)
                ->get(),
        ]);
    })->name('admin.audit-logs');

    
});

require __DIR__.'/auth.php';
