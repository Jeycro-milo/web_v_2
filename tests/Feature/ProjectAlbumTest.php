<?php

namespace Tests\Feature;

use App\Models\ProjectAlbum;
use App\Models\ProjectAlbumImage;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectAlbumTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_public_authorities_page_lists_period_albums_and_detail_preserves_their_members(): void
    {
        ProjectAlbum::query()->where('year', 2026)->update(['layout' => 'gallery']);

        $this->get(route('public.proyectos'))
            ->assertOk()
            ->assertSee('Autoridades y comunidad')
            ->assertSee('Construyendo Comunidad, Preservando Tradiciones')
            ->assertSee('15+')
            ->assertSee('20+')
            ->assertSee('30+')
            ->assertSee('Comprometidos con el Desarrollo Integral de Nuestra Comunidad')
            ->assertSee('images/comunidad.jpeg')
            ->assertSee('Autoridades vigentes')
            ->assertSee('Jeisson Chalpartar')
            ->assertSee('Memoria · 2026')
            ->assertSee('lg:grid-cols-[1.25fr_0.75fr]', false)
            ->assertDontSee('Ver periodo completo')
            ->assertDontSee(route('public.proyectos.album', 2026), false);

        $this->get(route('public.proyectos.album', 2026))
            ->assertOk()
            ->assertSee('Jeisson Chalpartar')
            ->assertSee('Honorable Corporación')
            ->assertSee('Guardia Indígena')
            ->assertSee('canonical');

        $this->get(route('public.proyectos.album', 1999))->assertNotFound();
    }

    public function test_admin_can_create_a_new_period_without_overwriting_the_previous_album(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.project-albums.index'))
            ->assertOk()
            ->assertSee('Programar cambio de autoridades')
            ->assertSee('Guardar cambio programado')
            ->assertSee('Ver ejemplo en modal')
            ->assertSee('Eliminar álbum')
            ->assertSee('Fecha y hora de inicio del periodo');

        $this->actingAs($admin)
            ->post(route('admin.project-albums.store'), [
                'year' => 2027,
                'starts_at' => '2027-01-01T00:00',
                'governor_name' => 'Gobernadora Nueva',
                'governor_photo' => UploadedFile::fake()->image('gobernadora.jpg'),
                'governor_description' => 'Reseña del nuevo periodo.',
                'corporation_description' => 'Corporación 2027.',
                'guard_description' => 'Guardia 2027.',
                'governor_images' => [UploadedFile::fake()->image('gobernadora-adicional.jpg')],
                'corporation_images' => [UploadedFile::fake()->image('corporacion-2027.jpg')],
                'guard_images' => [UploadedFile::fake()->image('guardia-2027.jpg')],
                'layout' => 'institutional',
            ])
            ->assertRedirect(route('admin.project-albums.index'));

        $newAlbum = ProjectAlbum::query()->where('year', 2027)->firstOrFail();
        $previousAlbum = ProjectAlbum::query()->where('year', 2026)->firstOrFail();
        $this->assertSame('institutional', $newAlbum->layout);
        $this->assertSame('2027-01-01 05:00:00', $newAlbum->starts_at->toDateTimeString());
        $this->assertSame($previousAlbum->id, ProjectAlbum::currentAt()?->id);
        $this->assertSame(4, ProjectAlbumImage::query()->where('project_album_id', $previousAlbum->id)->count());
        $this->assertSame(3, ProjectAlbumImage::query()->where('project_album_id', $newAlbum->id)->count());
        $this->assertSame(1, ProjectAlbumImage::query()->where('project_album_id', $newAlbum->id)->where('section', 'gobernador')->count());
        $this->assertSame(10, $newAlbum->governor_photo_width);
        $this->assertSame(10, $newAlbum->governor_photo_height);
        Storage::disk('public')->assertExists($newAlbum->governor_photo);
        foreach ($newAlbum->images as $image) {
            $this->assertSame(10, $image->width);
            $this->assertSame(10, $image->height);
            Storage::disk('public')->assertExists($image->file_path);
        }

        $this->actingAs($admin)
            ->get(route('admin.project-albums.index'))
            ->assertSee('Pendiente')
            ->assertSee('Pendiente hasta');

        $this->get(route('public.proyectos'))
            ->assertOk()
            ->assertSee('Autoridades vigentes')
            ->assertSee('Jeisson Chalpartar')
            ->assertDontSee('Gobernadora Nueva');
        $this->get(route('public.proyectos.album', 2027))->assertNotFound();

        $this->travelTo(Carbon::parse('2027-01-01 04:59:59', 'UTC'));
        $this->get(route('public.proyectos'))
            ->assertSee('Jeisson Chalpartar')
            ->assertDontSee('Gobernadora Nueva');
        $this->travelTo(Carbon::parse('2027-01-01 05:00:00', 'UTC'));
        $this->assertSame($newAlbum->id, ProjectAlbum::currentAt()?->id);
        $this->get(route('public.proyectos'))
            ->assertOk()
            ->assertSee('Autoridades vigentes')
            ->assertSee('Gobernadora Nueva')
            ->assertSee('Memoria de periodos anteriores')
            ->assertSee('Jeisson Chalpartar')
            ->assertSee('min-h-[420px]', false)
            ->assertSee('Periodo 2026')
            ->assertSee('Ver periodo')
            ->assertDontSee('Ver periodo completo')
            ->assertSee(route('public.proyectos.album', 2026), false);

        $this->get(route('public.proyectos.album', 2027))
            ->assertOk()
            ->assertSee('Gobernadora Nueva')
            ->assertSee('Corporación 2027.')
            ->assertSee('Guardia 2027.');
        $this->travelBack();
    }

    public function test_optional_authority_sections_are_hidden_without_images(): void
    {
        $album = ProjectAlbum::query()->where('year', 2026)->firstOrFail();
        ProjectAlbumImage::query()
            ->where('project_album_id', $album->id)
            ->whereIn('section', ['corporation', 'guardia'])
            ->delete();
        $album->update([
            'corporation_description' => 'Texto de corporacion sin foto',
            'guard_description' => 'Texto de guardia sin foto',
        ]);

        foreach (ProjectAlbum::LAYOUTS as $layout) {
            $album->update(['layout' => $layout]);

            foreach ([route('public.proyectos'), route('public.proyectos.album', 2026)] as $url) {
                $response = $this->get($url)->assertOk();
                $this->assertStringNotContainsString('Texto de corporacion sin foto', $response->getContent());
                $this->assertStringNotContainsString('Texto de guardia sin foto', $response->getContent());
            }
        }
    }

    public function test_replacing_album_photos_keeps_untouched_sections_and_the_cover(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $album = ProjectAlbum::query()->where('year', 2026)->firstOrFail();
        $originalCorporation = $album->images()->where('section', 'corporation')->firstOrFail();
        $originalCorporationId = $originalCorporation->id;
        $originalGuardIds = $album->images()->where('section', 'guardia')->pluck('id')->all();
        $coverPath = $album->governor_photo;
        $oldCorporationPath = 'project-albums/2026/corporation/old.jpg';
        $originalCorporation->update(['file_path' => $oldCorporationPath]);
        Storage::disk('public')->put($oldCorporationPath, 'old corporation photo');

        $this->actingAs($admin)
            ->put(route('admin.project-albums.update', $album), [
                'year' => 2026,
                'starts_at' => $album->starts_at->setTimezone('America/Bogota')->format('Y-m-d\TH:i'),
                'governor_name' => $album->governor_name,
                'governor_description' => $album->governor_description,
                'corporation_description' => $album->corporation_description,
                'guard_description' => $album->guard_description,
                'governor_images' => [UploadedFile::fake()->image('gobernador-adicional.jpg')],
                'corporation_images' => [
                    UploadedFile::fake()->image('corporacion-nueva-1.jpg'),
                    UploadedFile::fake()->image('corporacion-nueva-2.jpg'),
                ],
                'layout' => 'gallery',
            ])
            ->assertRedirect(route('admin.project-albums.index'));

        $this->assertSame($coverPath, $album->fresh()->governor_photo);
        $this->assertSame(1, $album->images()->where('section', 'gobernador')->count());
        $this->assertSame(2, $album->images()->where('section', 'corporation')->count());
        $this->assertSame(3, $album->images()->where('section', 'guardia')->count());
        $this->assertDatabaseMissing('project_album_images', ['id' => $originalCorporationId]);
        Storage::disk('public')->assertMissing($oldCorporationPath);
        foreach ($originalGuardIds as $imageId) {
            $this->assertDatabaseHas('project_album_images', [
                'id' => $imageId,
                'project_album_id' => $album->id,
            ]);
        }
        $this->assertSame('gallery', $album->fresh()->layout);
    }

    public function test_admin_can_remove_selected_photos_without_deleting_shared_files(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $album = ProjectAlbum::query()->where('year', 2026)->firstOrFail();
        $sharedImage = $album->images()->where('section', 'corporation')->firstOrFail();
        $ownedImage = $album->images()->where('section', 'guardia')->firstOrFail();
        $ownedPath = 'project-albums/2026/guardia/removable.jpg';

        $ownedImage->update(['file_path' => $ownedPath]);
        Storage::disk('public')->put($sharedImage->file_path, 'shared photo');
        Storage::disk('public')->put($ownedPath, 'uploaded photo');

        $this->actingAs($admin)
            ->put(route('admin.project-albums.update', $album), [
                'year' => 2026,
                'starts_at' => $album->starts_at->setTimezone('America/Bogota')->format('Y-m-d\TH:i'),
                'governor_name' => $album->governor_name,
                'governor_description' => $album->governor_description,
                'corporation_description' => $album->corporation_description,
                'guard_description' => $album->guard_description,
                'layout' => $album->layout,
                'remove_images' => [$sharedImage->id, $ownedImage->id],
            ])
            ->assertRedirect(route('admin.project-albums.index'));

        $this->assertDatabaseMissing('project_album_images', ['id' => $sharedImage->id]);
        $this->assertDatabaseMissing('project_album_images', ['id' => $ownedImage->id]);
        Storage::disk('public')->assertExists($sharedImage->file_path);
        Storage::disk('public')->assertMissing($ownedPath);
    }

    public function test_album_photo_upload_limits_are_enforced(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.project-albums.store'), [
                'year' => 2027,
                'starts_at' => '2027-01-01T00:00',
                'governor_name' => 'Gobernador de prueba',
                'governor_photo' => UploadedFile::fake()->image('portada.jpg'),
                'governor_images' => [
                    UploadedFile::fake()->image('gobernador-1.jpg'),
                    UploadedFile::fake()->image('gobernador-2.jpg'),
                ],
                'corporation_images' => [
                    UploadedFile::fake()->image('corporacion-1.jpg'),
                    UploadedFile::fake()->image('corporacion-2.jpg'),
                    UploadedFile::fake()->image('corporacion-3.jpg'),
                    UploadedFile::fake()->image('corporacion-4.jpg'),
                ],
                'guard_images' => [
                    UploadedFile::fake()->image('guardia-1.jpg'),
                    UploadedFile::fake()->image('guardia-2.jpg'),
                    UploadedFile::fake()->image('guardia-3.jpg'),
                    UploadedFile::fake()->image('guardia-4.jpg'),
                ],
                'layout' => 'editorial',
            ])
            ->assertSessionHasErrors([
                'governor_images',
                'corporation_images',
                'guard_images',
            ]);
    }

    public function test_admin_can_delete_an_album_and_only_its_uploaded_photos(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $album = ProjectAlbum::query()->where('year', 2026)->firstOrFail();
        $coverPath = 'project-albums/2026/portada/cover.jpg';
        $uploadedPath = 'project-albums/2026/guardia/guard.jpg';
        $sharedPath = 'images/gobernador.jpeg';

        $album->update(['governor_photo' => $coverPath]);
        $album->images()->create([
            'section' => 'guardia',
            'file_path' => $uploadedPath,
            'alt_text' => 'Foto cargada para el álbum',
            'sort_order' => 4,
        ]);
        Storage::disk('public')->put($coverPath, 'cover');
        Storage::disk('public')->put($uploadedPath, 'guard');
        Storage::disk('public')->put($sharedPath, 'shared');

        $this->actingAs($admin)
            ->delete(route('admin.project-albums.destroy', $album))
            ->assertRedirect(route('admin.project-albums.index'));

        $this->assertDatabaseMissing('project_albums', ['id' => $album->id]);
        $this->assertDatabaseMissing('project_album_images', ['project_album_id' => $album->id]);
        Storage::disk('public')->assertMissing($coverPath);
        Storage::disk('public')->assertMissing($uploadedPath);
        Storage::disk('public')->assertExists($sharedPath);
    }

    public function test_album_management_is_restricted_to_admin_roles(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get(route('admin.project-albums.index'))
            ->assertForbidden();
    }

    public function test_sitemap_includes_album_periods_and_excludes_removed_public_pages(): void
    {
        $this->get(route('public.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('public.proyectos.album', 2026), false)
            ->assertDontSee('/juegos');
    }

    private function createAdmin(): User
    {
        $role = Role::query()->create(['name' => 'admin']);

        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }
}
