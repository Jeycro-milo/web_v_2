<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectAlbum;
use App\Models\ProjectAlbumImage;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class ProjectAlbumController extends Controller
{
    private const PERIOD_TIMEZONE = 'America/Bogota';

    public function index(): View
    {
        $now = now();
        $albums = ProjectAlbum::query()
            ->with('images')
            ->orderByDesc('starts_at')
            ->orderByDesc('year')
            ->get();
        $currentAlbumId = ProjectAlbum::currentAt($now)?->id;

        $albums->each(function (ProjectAlbum $album) use ($currentAlbumId, $now) {
            $album->setAttribute('is_current', $album->id === $currentAlbumId);
            $album->setAttribute('is_scheduled', $album->starts_at?->isAfter($now) ?? false);
        });

        return view('admin.project-albums', [
            'albums' => $albums,
            'layouts' => ProjectAlbum::LAYOUTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['governor_photo'] = $this->storePhoto(
            $request->file('governor_photo'),
            $data['year'],
            'portada'
        );

        $album = DB::transaction(function () use ($request, $data) {
            $album = ProjectAlbum::query()->create(Arr::only($data, [
                'year',
                'starts_at',
                'governor_name',
                'governor_photo',
                'governor_description',
                'corporation_description',
                'guard_description',
                'layout',
            ]));

            $this->appendPhotos($album, $request, 'governor_images', 'gobernador');
            $this->appendPhotos($album, $request, 'corporation_images', 'corporation');
            $this->appendPhotos($album, $request, 'guard_images', 'guardia');

            return $album;
        });

        AuditLogger::log('project_album.created', $album);

        return redirect()
            ->route('admin.project-albums.index')
            ->with('status', 'Cambio de autoridades guardado y programado.');
    }

    public function update(Request $request, ProjectAlbum $projectAlbum): RedirectResponse
    {
        $data = $this->validatedData($request, $projectAlbum);
        $previousCover = $request->hasFile('governor_photo')
            ? $projectAlbum->governor_photo
            : null;

        if ($request->hasFile('governor_photo')) {
            $data['governor_photo'] = $this->storePhoto(
                $request->file('governor_photo'),
                $data['year'],
                'portada'
            );
        }

        $obsoletePaths = DB::transaction(function () use ($request, $data, $projectAlbum, $previousCover) {
            $projectAlbum->update(Arr::only($data, [
                'year',
                'starts_at',
                'governor_name',
                'governor_photo',
                'governor_description',
                'corporation_description',
                'guard_description',
                'layout',
            ]));

            $obsoletePaths = collect([$previousCover])->filter();
            $obsoletePaths = $obsoletePaths
                ->merge($this->replacePhotosIfUploaded($projectAlbum, $request, 'governor_images', 'gobernador'))
                ->merge($this->replacePhotosIfUploaded($projectAlbum, $request, 'corporation_images', 'corporation'))
                ->merge($this->replacePhotosIfUploaded($projectAlbum, $request, 'guard_images', 'guardia'));

            $imagesToRemove = $projectAlbum->images()
                ->whereIn('id', $data['remove_images'] ?? [])
                ->get();

            $obsoletePaths = $obsoletePaths
                ->merge($imagesToRemove->pluck('file_path'))
                ->unique()
                ->values();

            if ($imagesToRemove->isNotEmpty()) {
                $projectAlbum->images()->whereIn('id', $imagesToRemove->modelKeys())->delete();
            }

            return $obsoletePaths;
        });

        $filesDeleted = $this->deleteManagedPhotos($obsoletePaths);
        AuditLogger::log('project_album.updated', $projectAlbum->refresh());

        $redirect = redirect()
            ->route('admin.project-albums.index')
            ->with('status', 'Información del periodo actualizada.');

        if (!$filesDeleted) {
            Log::warning('Some replaced project album files could not be deleted.', [
                'project_album_id' => $projectAlbum->id,
                'file_paths' => $obsoletePaths->all(),
            ]);

            return $redirect->with('warning', 'Los cambios se guardaron, pero algunos archivos anteriores no pudieron borrarse del disco público.');
        }

        return $redirect;
    }

    public function destroy(ProjectAlbum $projectAlbum): RedirectResponse
    {
        $year = $projectAlbum->year;
        $filePaths = collect([$projectAlbum->governor_photo])
            ->merge($projectAlbum->images->pluck('file_path'))
            ->filter(fn (string $path) => str_starts_with($path, 'project-albums/'))
            ->unique()
            ->values();

        DB::transaction(fn () => $projectAlbum->delete());

        $filesDeleted = $filePaths->isEmpty()
            || Storage::disk('public')->delete($filePaths->all());

        AuditLogger::log('project_album.deleted', $projectAlbum, ['year' => $year]);

        if (!$filesDeleted) {
            Log::warning('Some project album files could not be deleted.', [
                'project_album_id' => $projectAlbum->id,
                'file_paths' => $filePaths->all(),
            ]);

            return redirect()
                ->route('admin.project-albums.index')
                ->with('status', 'Memoria del periodo eliminada.')
                ->with('warning', 'El periodo se eliminó, pero algunos archivos no pudieron borrarse del disco público.');
        }

        return redirect()
            ->route('admin.project-albums.index')
            ->with('status', 'Memoria del periodo eliminada.');
    }

    private function validatedData(Request $request, ?ProjectAlbum $album = null): array
    {
        $yearRule = Rule::unique('project_albums', 'year');
        if ($album) {
            $yearRule->ignore($album->id);
        }

        $data = $request->validate([
            'year' => ['required', 'integer', 'min:1900', 'max:2200', $yearRule],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'governor_name' => ['required', 'string', 'max:160'],
            'governor_photo' => [$album ? 'nullable' : 'required', 'image', 'max:30720'],
            'governor_images' => ['nullable', 'array', 'max:1'],
            'governor_images.*' => ['image', 'max:30720'],
            'governor_description' => ['nullable', 'string', 'max:10000'],
            'corporation_description' => ['nullable', 'string', 'max:10000'],
            'guard_description' => ['nullable', 'string', 'max:10000'],
            'corporation_images' => ['nullable', 'array', 'max:3'],
            'corporation_images.*' => ['image', 'max:30720'],
            'guard_images' => ['nullable', 'array', 'max:3'],
            'guard_images.*' => ['image', 'max:30720'],
            'remove_images' => [$album ? 'nullable' : 'prohibited', 'array'],
            'remove_images.*' => [
                'required',
                'integer',
                'distinct',
                ...($album ? [Rule::exists('project_album_images', 'id')->where('project_album_id', $album->id)] : ['prohibited']),
            ],
            'layout' => ['required', Rule::in(ProjectAlbum::LAYOUTS)],
        ], [
            'year.unique' => 'Ya existe un álbum para ese periodo.',
            'starts_at.required' => 'Indica la fecha y hora en que inicia el periodo.',
            'governor_photo.required' => 'La foto del gobernador es la portada del álbum y es obligatoria.',
            'governor_images.max' => 'Puedes guardar una foto adicional del gobernador además de la portada.',
            'corporation_images.max' => 'Puedes guardar hasta 3 fotos de la Corporación.',
            'guard_images.max' => 'Puedes guardar hasta 3 fotos de la Guardia Indígena.',
        ]);

        $data['starts_at'] = Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $data['starts_at'],
            self::PERIOD_TIMEZONE
        )->utc();

        return $data;
    }

    private function appendPhotos(
        ProjectAlbum $album,
        Request $request,
        string $input,
        string $section
    ): void {
        $nextOrder = (int) ProjectAlbumImage::query()
            ->where('project_album_id', $album->id)
            ->where('section', $section)
            ->max('sort_order') + 1;
        $altTexts = [
            'gobernador' => 'Gobernador del Resguardo Indígena de Yascual',
            'corporation' => 'Corporación del Resguardo Indígena de Yascual',
            'guardia' => 'Guardia Indígena del Resguardo de Yascual',
        ];

        foreach ($request->file($input, []) ?? [] as $index => $file) {
            $path = $this->storePhoto($file, $album->year, $section);

            $album->images()->create([
                'section' => $section,
                'file_path' => $path,
                'alt_text' => $altTexts[$section],
                'sort_order' => $nextOrder + $index,
            ]);
        }
    }

    private function replacePhotosIfUploaded(
        ProjectAlbum $album,
        Request $request,
        string $input,
        string $section
    ): Collection {
        if (!$request->hasFile($input)) {
            return collect();
        }

        $obsoletePaths = $album->images()
            ->where('section', $section)
            ->pluck('file_path');
        $album->images()->where('section', $section)->delete();
        $this->appendPhotos($album, $request, $input, $section);

        return $obsoletePaths;
    }

    private function storePhoto(UploadedFile $file, int $year, string $section): string
    {
        $path = $file->storeAs(
            "project-albums/{$year}/{$section}",
            Str::uuid().'.'.$file->extension(),
            'public'
        );

        if ($path === false) {
            throw new RuntimeException('No se pudo guardar una fotografía del álbum.');
        }

        return $path;
    }

    private function deleteManagedPhotos(iterable $filePaths): bool
    {
        $managedPaths = collect($filePaths)
            ->filter(fn ($path) => is_string($path) && str_starts_with($path, 'project-albums/'))
            ->unique()
            ->values();

        return $managedPaths->isEmpty()
            || Storage::disk('public')->delete($managedPaths->all());
    }
}
