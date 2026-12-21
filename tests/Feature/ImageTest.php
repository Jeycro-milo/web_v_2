<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Event;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_uploaded_image_filenames_use_the_title_on_create_and_replacement(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::query()->create(['name' => 'super_admin'])->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post(route('images.store'), [
            'title' => 'Fiesta cultural en Yascual',
            'description' => 'Celebración comunitaria.',
            'file' => UploadedFile::fake()->image('foto.jpg'),
            'file_2' => UploadedFile::fake()->image('detalle.jpg'),
        ])->assertRedirect();

        $image = Image::query()->firstOrFail();
        $this->assertStringStartsWith('images/fiesta-cultural-en-yascual-', $image->file_path);
        $this->assertStringStartsWith('images/fiesta-cultural-en-yascual-', $image->file_path_2);
        $this->assertSame('Fiesta cultural en Yascual', $image->alt_text);
        $this->assertSame(10, $image->width);
        $this->assertSame(10, $image->height);
        Storage::disk('public')->assertExists($image->file_path);
        Storage::disk('public')->assertExists($image->file_path_2);

        $previousPath = $image->file_path;
        $this->actingAs($admin)->put(route('images.update', $image), [
            'title' => 'Encuentro cultural de Yascual',
            'file' => UploadedFile::fake()->image('nueva-foto.jpg'),
        ])->assertRedirect();

        $image->refresh();
        $this->assertStringStartsWith('images/encuentro-cultural-de-yascual-', $image->file_path);
        Storage::disk('public')->assertMissing($previousPath);
        Storage::disk('public')->assertExists($image->file_path);
    }

    public function test_event_images_use_the_event_slug_alt_fallback_and_maximum_width(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::query()->create(['name' => 'super_admin'])->id,
            'is_active' => true,
        ]);
        $event = Event::query()->create([
            'title' => 'Fiesta de la Cosecha',
            'starts_at' => now(),
        ]);

        $this->actingAs($admin)->post(route('images.store'), [
            'event_id' => $event->id,
            'title' => 'Fotografía principal',
            'file' => UploadedFile::fake()->image('cosecha.jpg', 2000, 1000),
        ])->assertRedirect();

        $image = Image::query()->firstOrFail();
        $this->assertStringStartsWith('images/fiesta-de-la-cosecha-', $image->file_path);
        $this->assertSame('Fiesta de la Cosecha', $image->alt_text);
        $this->assertSame(1600, $image->width);
        $this->assertSame(800, $image->height);

        $this->actingAs($admin)->put(route('images.update', $image), [
            'alt_text' => 'La comunidad participa en la Fiesta de la Cosecha',
        ])->assertRedirect();

        $this->assertSame('La comunidad participa en la Fiesta de la Cosecha', $image->fresh()->alt_text);
    }

    public function test_both_image_upload_panels_expose_the_optional_alt_text_field(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::query()->create(['name' => 'super_admin'])->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.images'))
            ->assertOk()
            ->assertSee('name="alt_text"', false);

        $this->actingAs($admin)
            ->get(route('panel.images'))
            ->assertOk()
            ->assertSee('name="alt_text"', false);
    }
}
