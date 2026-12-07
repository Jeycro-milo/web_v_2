<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageController extends Controller
{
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
        try {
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
                'description' => ['nullable', 'string'],
                'file' => ['required', 'image', 'max:30720'],
                'file_2' => ['nullable', 'image', 'max:30720'],
                'file_3' => ['nullable', 'image', 'max:30720'],
                'published_at' => ['nullable', 'date'],
            ]);

            $path = $this->storeImageFile($request->file('file'), $data['title']);
            $path2 = $request->hasFile('file_2')
                ? $this->storeImageFile($request->file('file_2'), $data['title'])
                : null;
            $path3 = $request->hasFile('file_3')
                ? $this->storeImageFile($request->file('file_3'), $data['title'])
                : null;

            $image = Image::create([
                'event_id' => $data['event_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'file_path' => $path,
                'file_path_2' => $path2,
                'file_path_3' => $path3,
                'published_at' => $data['published_at'] ?? null,
                'uploaded_by' => $user->id,
            ]);

            AuditLogger::log('image.created', $image);

            if ($request->expectsJson()) {
                return response()->json($image, 201);
            }

            return back()->with('status', 'Imagen subida correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al subir imagen: ' . $e->getMessage());
        }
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
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'image', 'max:30720'],
            'file_2' => ['nullable', 'image', 'max:30720'],
            'file_3' => ['nullable', 'image', 'max:30720'],
            'published_at' => ['nullable', 'date'],
        ]);

        $title = $data['title'] ?? $image->title;

        if ($request->hasFile('file')) {
            $data['file_path'] = $this->storeImageFile($request->file('file'), $title);
        }

        if ($request->hasFile('file_2')) {
            $data['file_path_2'] = $this->storeImageFile($request->file('file_2'), $title);
        }

        if ($request->hasFile('file_3')) {
            $data['file_path_3'] = $this->storeImageFile($request->file('file_3'), $title);
        }

        $image->update($data);
        AuditLogger::log('image.updated', $image);

        if ($request->expectsJson()) {
            return response()->json($image);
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
        $image->forceDelete();
        AuditLogger::log('image.force_deleted', $image);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Imagen borrada definitivamente']);
        }

        return back()->with('status', 'Imagen borrada definitivamente.');
    }

    private function storeImageFile(UploadedFile $file, string $title): string
    {
        $filename = (Str::slug($title) ?: 'imagen')
            .'-'.Str::uuid()
            .'.'.($file->extension() ?: 'jpg');

        $path = $file->storeAs('images', $filename, 'public');

        if ($path === false) {
            throw new \RuntimeException('No se pudo guardar el archivo de imagen.');
        }

        return $path;
    }
}
