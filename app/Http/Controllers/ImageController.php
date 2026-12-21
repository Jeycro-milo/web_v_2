<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Event;
use App\Services\AuditLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImageController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService)
    {
    }

    public function index()
    {
        $query = Image::query()->with('event');
        if ($eventId = request('event_id')) {
            $query->where('event_id', $eventId);
        }
        if (request()->boolean('with_deleted') && auth()->user()?->isSuperAdmin()) {
            $query->withTrashed();
        }
        return response()->json($query->latest()->get());
    }

    public function create()
    {
        abort(405);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->with('error', 'No autenticado.');
        }

        if (!$user->hasPermission('upload_images')) {
            return back()->with('error', 'No tienes permiso para subir imágenes.');
        }

        $data = $request->validate([
            'event_id' => ['nullable', 'exists:events,id'],
            'title' => ['required', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'image', 'max:30720'],
            'file_2' => ['nullable', 'image', 'max:30720'],
            'file_3' => ['nullable', 'image', 'max:30720'],
            'published_at' => ['nullable', 'date'],
        ]);

        $storedPaths = [];

        try {
            $event = ! empty($data['event_id']) ? Event::findOrFail($data['event_id']) : null;
            $filenameBasis = $event?->title ?? $data['title'];
            $files = [];

            foreach (['file', 'file_2', 'file_3'] as $slot => $input) {
                if ($request->hasFile($input)) {
                    $files[$slot] = $this->imageUploadService->store(
                        $request->file($input),
                        'images',
                        $filenameBasis,
                        $input
                    );
                    $storedPaths[] = $files[$slot]['path'];
                }
            }

            $image = DB::transaction(fn () => Image::create([
                'event_id' => $event?->id,
                'title' => $data['title'],
                'alt_text' => $this->resolveAltText($data['alt_text'] ?? null, $event?->title, $data['title']),
                'description' => $data['description'] ?? null,
                'file_path' => $files[0]['path'],
                'file_path_2' => $files[1]['path'] ?? null,
                'file_path_3' => $files[2]['path'] ?? null,
                'width' => $files[0]['width'],
                'height' => $files[0]['height'],
                'width_2' => $files[1]['width'] ?? null,
                'height_2' => $files[1]['height'] ?? null,
                'width_3' => $files[2]['width'] ?? null,
                'height_3' => $files[2]['height'] ?? null,
                'published_at' => $data['published_at'] ?? null,
                'uploaded_by' => $user->id,
            ]));
        } catch (Throwable $exception) {
            if ($storedPaths !== [] && ! Storage::disk('public')->delete($storedPaths)) {
                Log::warning('Some new event image files could not be removed after a failed upload.', [
                    'file_paths' => $storedPaths,
                ]);
            }

            throw $exception;
        }

        AuditLogger::log('image.created', $image);

        if ($request->expectsJson()) {
            return response()->json($image, 201);
        }

        return back()->with('status', 'Imagen subida correctamente.');
    }

    public function show(string $id)
    {
        return response()->json(Image::with('event')->findOrFail($id));
    }

    public function edit(string $id)
    {
        abort(405);
    }

    public function update(Request $request, string $id)
    {
        $image = Image::findOrFail($id);

        $data = $request->validate([
            'event_id' => ['nullable', 'exists:events,id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'alt_text' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'image', 'max:30720'],
            'file_2' => ['nullable', 'image', 'max:30720'],
            'file_3' => ['nullable', 'image', 'max:30720'],
            'published_at' => ['nullable', 'date'],
        ]);

        $title = $data['title'] ?? $image->title;
        $eventId = array_key_exists('event_id', $data) ? $data['event_id'] : $image->event_id;
        $event = $eventId ? Event::findOrFail($eventId) : null;
        $filenameBasis = $event?->title ?? $title;
        $previousPaths = [];
        $storedPaths = [];

        if (array_key_exists('alt_text', $data) || $eventId !== $image->event_id) {
            $data['alt_text'] = $this->resolveAltText($data['alt_text'] ?? null, $event?->title, $title);
        }

        try {
            foreach ([
                'file' => ['file_path', 'width', 'height'],
                'file_2' => ['file_path_2', 'width_2', 'height_2'],
                'file_3' => ['file_path_3', 'width_3', 'height_3'],
            ] as $input => [$pathColumn, $widthColumn, $heightColumn]) {
                if (! $request->hasFile($input)) {
                    continue;
                }

                $stored = $this->imageUploadService->store(
                    $request->file($input),
                    'images',
                    $filenameBasis,
                    $input
                );
                $data[$pathColumn] = $stored['path'];
                $data[$widthColumn] = $stored['width'];
                $data[$heightColumn] = $stored['height'];
                $storedPaths[] = $stored['path'];
                $previousPaths[] = $image->{$pathColumn};
            }

            DB::transaction(fn () => $image->update($data));
        } catch (Throwable $exception) {
            if ($storedPaths !== [] && ! Storage::disk('public')->delete($storedPaths)) {
                Log::warning('Some replacement image files could not be removed after a failed update.', [
                    'image_id' => $image->id,
                    'file_paths' => $storedPaths,
                ]);
            }

            throw $exception;
        }

        $image->refresh();
        $managedPreviousPaths = array_values(array_filter(
            $previousPaths,
            fn (?string $path) => $path && str_starts_with($path, 'images/')
        ));
        $previousFilesDeleted = $managedPreviousPaths === []
            || Storage::disk('public')->delete($managedPreviousPaths);
        if (! $previousFilesDeleted) {
            Log::warning('Some replaced image files could not be deleted.', [
                'image_id' => $image->id,
                'file_paths' => $managedPreviousPaths,
            ]);
        }

        AuditLogger::log('image.updated', $image);

        if ($request->expectsJson()) {
            return $previousFilesDeleted
                ? response()->json($image)
                : response()->json([
                    'image' => $image,
                    'warning' => 'La imagen se actualizó, pero algunos archivos anteriores no pudieron borrarse.',
                ]);
        }

        if (! $previousFilesDeleted) {
            return back()
                ->with('status', 'Imagen actualizada.')
                ->with('warning', 'La imagen se actualizó, pero algunos archivos anteriores no pudieron borrarse del disco público.');
        }

        return back()->with('status', 'Imagen actualizada.');
    }

    public function destroy(string $id)
    {
        $image = Image::findOrFail($id);
        $image->delete();
        AuditLogger::log('image.deleted', $image);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Imagen eliminada (soft delete)']);
        }

        return back()->with('status', 'Imagen eliminada.');
    }

    public function restore(Request $request, string $id)
    {
        $image = Image::onlyTrashed()->findOrFail($id);

        if ($image->deleted_at?->lt(now()->subDays(8))) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'El periodo de recuperación expiró'], 422);
            }

            return back()->with('status', 'El periodo de recuperación expiró.');
        }

        $image->restore();
        AuditLogger::log('image.restored', $image);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Imagen restaurada']);
        }

        return back()->with('status', 'Imagen restaurada.');
    }

    public function forceDelete(Request $request, string $id)
    {
        if (! $request->boolean('confirm')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Confirmación requerida'], 422);
            }

            return back()->with('status', 'Confirmación requerida.');
        }

        $image = Image::onlyTrashed()->findOrFail($id);
        $filePaths = collect([
            $image->file_path,
            $image->file_path_2,
            $image->file_path_3,
        ])->filter(fn (?string $path) => $path && str_starts_with($path, 'images/'));
        $image->forceDelete();
        $filesDeleted = $filePaths->isEmpty()
            || Storage::disk('public')->delete($filePaths->all());
        AuditLogger::log('image.force_deleted', $image);

        if (! $filesDeleted) {
            Log::warning('Some permanently deleted image files could not be removed.', [
                'image_id' => $image->id,
                'file_paths' => $filePaths->all(),
            ]);
        }

        if ($request->expectsJson()) {
            return $filesDeleted
                ? response()->json(['message' => 'Imagen borrada definitivamente'])
                : response()->json([
                    'message' => 'Imagen borrada definitivamente',
                    'warning' => 'Algunos archivos no pudieron borrarse del disco público.',
                ]);
        }

        if (! $filesDeleted) {
            return back()
                ->with('status', 'Imagen borrada definitivamente.')
                ->with('warning', 'La imagen se borró, pero algunos archivos no pudieron eliminarse del disco público.');
        }

        return back()->with('status', 'Imagen borrada definitivamente.');
    }

    private function resolveAltText(?string $altText, ?string $eventTitle, string $imageTitle): string
    {
        $altText = trim((string) $altText);

        return $altText !== '' ? $altText : ($eventTitle ?: $imageTitle);
    }
}
