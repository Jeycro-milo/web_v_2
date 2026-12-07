<?php

namespace Tests\Feature;

use App\Models\Image;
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
        Storage::disk('public')->assertExists($image->file_path);
        Storage::disk('public')->assertExists($image->file_path_2);

        $this->actingAs($admin)->put(route('images.update', $image), [
            'title' => 'Encuentro cultural de Yascual',
            'file' => UploadedFile::fake()->image('nueva-foto.jpg'),
        ])->assertRedirect();

        $image->refresh();
        $this->assertStringStartsWith('images/encuentro-cultural-de-yascual-', $image->file_path);
        Storage::disk('public')->assertExists($image->file_path);
    }
}
