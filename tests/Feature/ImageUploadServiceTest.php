<?php

namespace Tests\Feature;

use App\Services\ImageUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ImageUploadServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_animated_gifs_within_the_width_limit_are_preserved(): void
    {
        $animatedGif = $this->animatedGif(800);
        $upload = UploadedFile::fake()->createWithContent('animated.gif', $animatedGif);

        $stored = app(ImageUploadService::class)->store($upload, 'images', 'Festival', 'file');

        $this->assertSame(800, $stored['width']);
        $this->assertSame('gif', pathinfo($stored['path'], PATHINFO_EXTENSION));
        $this->assertSame($animatedGif, Storage::disk('public')->get($stored['path']));
    }

    public function test_animated_gifs_wider_than_the_limit_are_rejected_without_losing_frames(): void
    {
        $upload = UploadedFile::fake()->createWithContent('animated.gif', $this->animatedGif(1601));

        try {
            app(ImageUploadService::class)->store($upload, 'images', 'Festival', 'file');
            $this->fail('Se esperaba un error de validación para un GIF animado demasiado ancho.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('1600 px', $exception->errors()['file'][0]);
        }

        $this->assertSame([], Storage::disk('public')->allFiles('images'));
    }

    private function animatedGif(int $width): string
    {
        $frame = imagecreatetruecolor($width, 1);
        $color = imagecolorallocate($frame, 40, 120, 80);
        imagefill($frame, 0, 0, $color);
        ob_start();
        imagegif($frame);
        $gif = ob_get_clean();
        imagedestroy($frame);

        $offset = 13;
        if ((ord($gif[10]) & 0x80) !== 0) {
            $offset += 3 * (1 << ((ord($gif[10]) & 0x07) + 1));
        }

        $frameStart = $offset;
        $offset += 11;

        while (($size = ord($gif[$offset++])) !== 0) {
            $offset += $size;
        }

        $imageFrame = substr($gif, $frameStart, $offset - $frameStart);
        $headerAndPalette = substr($gif, 0, $frameStart);
        $graphicsControl = "\x21\xF9\x04\x00\x0A\x00\x00\x00";

        return $headerAndPalette.$graphicsControl.$imageFrame.$graphicsControl.$imageFrame."\x3B";
    }
}
