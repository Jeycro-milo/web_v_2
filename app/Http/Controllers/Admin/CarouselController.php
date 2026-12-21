<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CarouselController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService)
    {
    }

    public function index(): View
    {
        return view('admin.carousels', [
            'carousels' => Carousel::query()
                ->with('items')
                ->latest('starts_at')
                ->latest('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm,ogv', 'max:51200'],
            'items.*.duration_seconds' => ['required', 'integer', 'between:1,300'],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $validated, &$storedPaths): void {
                $carousel = Carousel::query()->create([
                    'name' => $validated['name'],
                    'starts_at' => $validated['starts_at'],
                    'ends_at' => $validated['ends_at'] ?? null,
                    'is_active' => true,
                ]);

                foreach ($validated['items'] as $position => $item) {
                    $file = $request->file("items.{$position}.file");
                    $mediaType = Str::startsWith((string) $file->getMimeType(), 'video/') ? 'video' : 'image';
                    $dimensions = null;

                    if ($mediaType === 'image') {
                        $dimensions = $this->imageUploadService->store(
                            $file,
                            'carousels',
                            $carousel->name,
                            "items.{$position}.file"
                        );
                        $path = $dimensions['path'];
                    } else {
                        $path = $file->store('carousels', 'public');
                        if (! $path) {
                            throw new \RuntimeException('No se pudo guardar uno de los archivos del carrusel.');
                        }
                    }

                    $storedPaths[] = $path;

                    $carousel->items()->create([
                        'file_path' => $path,
                        'original_name' => Str::limit($file->getClientOriginalName(), 255, ''),
                        'media_type' => $mediaType,
                        'duration_seconds' => $item['duration_seconds'],
                        'position' => count($storedPaths) - 1,
                        'width' => $dimensions['width'] ?? null,
                        'height' => $dimensions['height'] ?? null,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('admin.carousels.index')
            ->with('status', 'El carrusel se guardó correctamente.');
    }

    public function toggle(Carousel $carousel): RedirectResponse
    {
        $carousel->update(['is_active' => ! $carousel->is_active]);

        return redirect()
            ->route('admin.carousels.index')
            ->with('status', $carousel->is_active
                ? 'El carrusel quedó habilitado.'
                : 'El carrusel quedó deshabilitado.');
    }

    public function updateSchedule(Request $request, Carousel $carousel): RedirectResponse
    {
        $request->merge(['starts_at' => $carousel->starts_at->toIso8601String()]);

        $validated = $request->validate([
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'starts_at' => ['required', 'date'],
        ]);

        $carousel->update(['ends_at' => $validated['ends_at'] ?? null]);

        return redirect()
            ->route('admin.carousels.index')
            ->with('status', $carousel->ends_at
                ? 'La fecha de finalización del carrusel se guardó correctamente.'
                : 'Se quitó la fecha de finalización; el carrusel no vencerá automáticamente.');
    }

    public function destroy(Carousel $carousel): RedirectResponse
    {
        $paths = $carousel->items()->pluck('file_path')->all();
        $carousel->delete();
        Storage::disk('public')->delete($paths);

        return redirect()
            ->route('admin.carousels.index')
            ->with('status', 'El carrusel y sus archivos se eliminaron correctamente.');
    }
}
