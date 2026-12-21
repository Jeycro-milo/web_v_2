<?php

namespace Tests\Feature;

use App\Models\Carousel;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CarouselTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_admin_can_create_a_carousel_with_an_image_and_duration(): void
    {
        $admin = $this->createAdmin();
        $endsAt = now()->addDay()->toIso8601String();
        $expectedEndsAt = \Illuminate\Support\Carbon::parse($endsAt)->format('Y-m-d H:i:s');

        $response = $this->actingAs($admin)->post(route('admin.carousels.store'), [
            'name' => 'Fiesta comunitaria',
            'starts_at' => now()->format('Y-m-d H:i:s'),
            'ends_at' => $endsAt,
            'items' => [
                [
                    'file' => UploadedFile::fake()->image('fiesta.jpg', 2000, 1000),
                    'duration_seconds' => 12,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.carousels.index'));
        $this->assertDatabaseHas('carousels', [
            'name' => 'Fiesta comunitaria',
            'is_active' => true,
            'ends_at' => $expectedEndsAt,
        ]);
        $this->assertDatabaseHas('carousel_items', [
            'media_type' => 'image',
            'duration_seconds' => 12,
            'original_name' => 'fiesta.jpg',
            'width' => 1600,
            'height' => 800,
        ]);
        $this->assertCount(1, Storage::disk('public')->allFiles('carousels'));

        $this->actingAs($admin)
            ->get(route('admin.carousels.index'))
            ->assertOk()
            ->assertSee('Crear carrusel')
            ->assertSee('Fiesta comunitaria');
    }

    public function test_non_admin_cannot_manage_carousels(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get(route('admin.carousels.index'))
            ->assertForbidden();
    }

    public function test_homepage_includes_search_metadata_for_the_resguardo(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Resguardo Indígena de Yascual | Yascual, Nariño, Colombia</title>', false)
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('<h1 class="text-3xl lg:text-5xl font-bold leading-tight">Resguardo Indígena de Yascual</h1>', false);
    }

    public function test_homepage_shows_only_the_latest_started_active_carousel(): void
    {
        $older = $this->createCarousel('Carrusel anterior', now()->subDay());
        $this->createCarousel('Carrusel vigente', now()->subHour());
        $this->createCarousel('Carrusel futuro', now()->addDay());
        $this->createCarousel('Carrusel deshabilitado', now()->subMinutes(10), false);
        $this->createCarousel('Carrusel finalizado', now()->subDay(), true, now()->subMinute());

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Carrusel vigente')
            ->assertSee('aria-label="Cerrar carrusel"', false)
            ->assertSee('Volver a abrir el carrusel')
            ->assertSee('reopen()', false)
            ->assertSee('mb-6 flex w-full max-w-2xl', false)
            ->assertSee('h-16 w-20 shrink-0', false)
            ->assertDontSee('fixed bottom-4 left-1/2', false)
            ->assertSee('text-xs font-semibold leading-snug text-white sm:text-sm', false)
            ->assertDontSee('truncate text-base font-bold text-white', false)
            ->assertSee('naturalWidth', false)
            ->assertSee('videoWidth', false)
            ->assertSee('expiresAt: slides[0].endsAt', false)
            ->assertSee('bg-slate-950/50', false)
            ->assertDontSee($older->name)
            ->assertDontSee('Carrusel futuro')
            ->assertDontSee('Carrusel deshabilitado')
            ->assertDontSee('Carrusel finalizado');

        $content = $response->getContent();
        $cardPosition = strpos($content, 'Volver a abrir el carrusel');
        $eventsPosition = strpos($content, 'Próximos eventos');

        $this->assertNotFalse($cardPosition);
        $this->assertNotFalse($eventsPosition);
        $this->assertLessThan($eventsPosition, $cardPosition);
    }

    public function test_carousel_is_not_rendered_on_other_public_pages(): void
    {
        $this->createCarousel('Carrusel solo en inicio', now());

        foreach (['/historia', '/cultura', '/contactos', '/galeria', '/proyectos', '/documentos', '/pqrs'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('Carrusel solo en inicio')
                ->assertDontSee('Volver a abrir el carrusel');
        }
    }

    public function test_gallery_separates_site_images_from_facebook_integration_progress(): void
    {
        $this->get('/galeria')
            ->assertOk()
            ->assertSee('Galería del Resguardo')
            ->assertSee('Publicaciones de Facebook')
            ->assertSee('En progreso · 15 %')
            ->assertSee('Conectando la galería con Facebook')
            ->assertSee('Avance del desarrollo')
            ->assertSee('name="q"', false)
            ->assertSee('name="event"', false);
    }

    public function test_expired_carousel_is_hidden_from_home_and_kept_in_admin_saved_list(): void
    {
        $admin = $this->createAdmin();
        $carousel = $this->createCarousel('Carrusel finalizado guardado', now()->subDay(), true, now()->subMinute());

        $this->get('/')
            ->assertOk()
            ->assertDontSee($carousel->name);

        $this->actingAs($admin)
            ->get(route('admin.carousels.index'))
            ->assertOk()
            ->assertSee($carousel->name)
            ->assertSee('Finalizado · Guardado');

        $this->assertDatabaseHas('carousels', ['id' => $carousel->id, 'is_active' => true]);
        $this->assertDatabaseHas('carousel_items', ['carousel_id' => $carousel->id]);
    }

    public function test_admin_can_set_an_end_date_for_an_existing_carousel(): void
    {
        $admin = $this->createAdmin();
        $carousel = $this->createCarousel('Carrusel sin fecha final', now()->subHour());
        $endsAt = now()->addHour()->toIso8601String();
        $expectedEndsAt = \Illuminate\Support\Carbon::parse($endsAt)->format('Y-m-d H:i:s');

        $this->actingAs($admin)
            ->patch(route('admin.carousels.schedule', $carousel), ['ends_at' => $endsAt])
            ->assertRedirect(route('admin.carousels.index'));

        $this->assertDatabaseHas('carousels', [
            'id' => $carousel->id,
            'ends_at' => $expectedEndsAt,
        ]);
    }

    public function test_public_footer_includes_about_contact_and_map(): void
    {
        $this->get('/contactos')
            ->assertOk()
            ->assertDontSee('Enlaces rápidos')
            ->assertSee('Este sitio fue creado para acercar a la comunidad')
            ->assertSee('aria-label="Contactos"', false)
            ->assertSee('Yascual, Providencia')
            ->assertSee('title="Mapa de Yascual, Providencia, Nariño"', false)
            ->assertSee('href="https://maps.app.goo.gl/jAxsNotmG45KvdXx7"', false);
    }

    public function test_admin_can_disable_and_delete_a_carousel(): void
    {
        $admin = $this->createAdmin();
        $carousel = $this->createCarousel('Carrusel gestionable', now());

        $this->actingAs($admin)
            ->patch(route('admin.carousels.toggle', $carousel))
            ->assertRedirect(route('admin.carousels.index'));
        $this->assertDatabaseHas('carousels', ['id' => $carousel->id, 'is_active' => false]);

        $this->actingAs($admin)
            ->delete(route('admin.carousels.destroy', $carousel))
            ->assertRedirect(route('admin.carousels.index'));
        $this->assertDatabaseMissing('carousels', ['id' => $carousel->id]);
        $this->assertDatabaseMissing('carousel_items', ['carousel_id' => $carousel->id]);
    }

    private function createAdmin(): User
    {
        $role = Role::query()->create(['name' => 'admin']);

        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }

    private function createCarousel(string $name, $startsAt, bool $active = true, $endsAt = null): Carousel
    {
        $carousel = Carousel::query()->create([
            'name' => $name,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'is_active' => $active,
        ]);

        $carousel->items()->create([
            'file_path' => 'carousels/'.$carousel->id.'.jpg',
            'original_name' => $name.'.jpg',
            'media_type' => 'image',
            'duration_seconds' => 8,
            'position' => 0,
        ]);

        return $carousel;
    }
}
