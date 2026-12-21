<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ImageUploadService
{
    private const MAX_WIDTH = 1600;

    private const MAX_PIXELS = 25000000;

    /**
     * @return array{path: string, width: int, height: int}
     */
    public function store(UploadedFile $file, string $directory, string $name, string $input): array
    {
        $image = $this->optimize($file, $input);
        $filename = (Str::slug($name) ?: 'imagen').'-'.Str::uuid().'.'.$image['extension'];
        $path = trim($directory, '/').'/'.$filename;

        if (! Storage::disk('public')->put($path, $image['contents'])) {
            throw new RuntimeException('No se pudo guardar la imagen procesada.');
        }

        return [
            'path' => $path,
            'width' => $image['width'],
            'height' => $image['height'],
        ];
    }

    /**
     * @return array{contents: string, extension: string, width: int, height: int}
     */
    private function optimize(UploadedFile $file, string $input): array
    {
        if (! extension_loaded('gd')) {
            throw ValidationException::withMessages([
                $input => 'El servidor no tiene habilitada la extensión GD para procesar imágenes.',
            ]);
        }

        $sourceContents = file_get_contents($file->getRealPath());
        $imageInfo = $sourceContents === false ? false : getimagesizefromstring($sourceContents);

        if ($imageInfo === false || $imageInfo[0] < 1 || $imageInfo[1] < 1) {
            throw ValidationException::withMessages([
                $input => 'No se pudo leer la imagen. Sube un archivo de imagen válido.',
            ]);
        }

        [$originalWidth, $originalHeight, $imageType] = $imageInfo;

        if (($originalWidth * $originalHeight) > $this->maxProcessablePixels()) {
            throw ValidationException::withMessages([
                $input => 'La imagen tiene demasiados píxeles para procesarla en el servidor. Reduce su tamaño antes de subirla.',
            ]);
        }

        if ($this->isAnimated($sourceContents, $imageType)) {
            if ($originalWidth > self::MAX_WIDTH) {
                throw ValidationException::withMessages([
                    $input => 'No se puede redimensionar un GIF, PNG o WebP animado con GD sin perder la animación. Reduce su ancho a 1600 px o menos antes de subirlo.',
                ]);
            }

            return [
                'contents' => $sourceContents,
                'extension' => $this->extensionFor($imageType),
                'width' => $originalWidth,
                'height' => $originalHeight,
            ];
        }

        $source = imagecreatefromstring($sourceContents);

        if ($source === false) {
            throw ValidationException::withMessages([
                $input => 'El servidor no pudo decodificar esta imagen.',
            ]);
        }

        $scale = min(1, self::MAX_WIDTH / $originalWidth);
        $width = max(1, (int) round($originalWidth * $scale));
        $height = max(1, (int) round($originalHeight * $scale));
        $outputFormat = $this->outputFormat($imageType);
        $extension = $this->extensionForFormat($outputFormat);
        $optimized = imagecreatetruecolor($width, $height);

        if ($optimized === false) {
            imagedestroy($source);

            throw ValidationException::withMessages([
                $input => 'No hay memoria suficiente para procesar esta imagen.',
            ]);
        }

        if (in_array($outputFormat, ['png', 'gif', 'webp', 'avif'], true)) {
            imagealphablending($optimized, false);
            imagesavealpha($optimized, true);
            $transparent = imagecolorallocatealpha($optimized, 0, 0, 0, 127);
            imagefill($optimized, 0, 0, $transparent);
        }

        $resampled = imagecopyresampled(
            $optimized,
            $source,
            0,
            0,
            0,
            0,
            $width,
            $height,
            $originalWidth,
            $originalHeight
        );

        if (! $resampled) {
            imagedestroy($optimized);
            imagedestroy($source);

            throw ValidationException::withMessages([
                $input => 'No se pudo redimensionar la imagen.',
            ]);
        }

        ob_start();
        try {
            $encoded = match ($outputFormat) {
                'jpeg' => imagejpeg($optimized, null, 82),
                'png' => imagepng($optimized, null, 6),
                'gif' => imagegif($optimized),
                'webp' => imagewebp($optimized, null, 82),
                'avif' => imageavif($optimized, null, 60),
            };
            $contents = ob_get_contents();
        } finally {
            ob_end_clean();
            imagedestroy($optimized);
            imagedestroy($source);
        }

        if (! $encoded || ! is_string($contents) || $contents === '') {
            throw ValidationException::withMessages([
                $input => 'No se pudo comprimir la imagen. Prueba con un archivo JPEG, PNG, GIF o WebP.',
            ]);
        }

        return [
            'contents' => $contents,
            'extension' => $extension,
            'width' => $width,
            'height' => $height,
        ];
    }

    private function maxProcessablePixels(): int
    {
        $limit = $this->memoryLimitBytes();

        if ($limit === null) {
            return self::MAX_PIXELS;
        }

        $available = $limit - memory_get_usage(true) - (16 * 1024 * 1024);

        return max(1, min(self::MAX_PIXELS, intdiv(max(1, $available), 8)));
    }

    private function memoryLimitBytes(): ?int
    {
        $limit = trim((string) ini_get('memory_limit'));

        if ($limit === '' || $limit === '-1') {
            return null;
        }

        $unit = strtolower(substr($limit, -1));
        $value = (float) $limit;

        return (int) match ($unit) {
            'g' => $value * 1024 * 1024 * 1024,
            'm' => $value * 1024 * 1024,
            'k' => $value * 1024,
            default => $value,
        };
    }

    private function isAnimated(string $contents, int $imageType): bool
    {
        return match ($imageType) {
            IMAGETYPE_GIF => $this->gifFrameCount($contents) > 1,
            IMAGETYPE_PNG => $this->pngIsAnimated($contents),
            IMAGETYPE_WEBP => $this->webpIsAnimated($contents),
            default => false,
        };
    }

    private function pngIsAnimated(string $contents): bool
    {
        $length = strlen($contents);
        $offset = 8;

        while ($offset + 12 <= $length) {
            $chunkLength = unpack('N', substr($contents, $offset, 4))[1];

            if (substr($contents, $offset + 4, 4) === 'acTL') {
                return true;
            }

            if ($chunkLength > $length - $offset - 12) {
                return false;
            }

            $offset += 12 + $chunkLength;
        }

        return false;
    }

    private function gifFrameCount(string $contents): int
    {
        $length = strlen($contents);
        $offset = 13;

        if ($length < $offset) {
            return 0;
        }

        $screenPacked = ord($contents[10]);
        if (($screenPacked & 0x80) !== 0) {
            $offset += 3 * (1 << (($screenPacked & 0x07) + 1));
        }

        $frames = 0;

        while ($offset < $length) {
            $marker = ord($contents[$offset++]);

            if ($marker === 0x3B) {
                break;
            }

            if ($marker === 0x21) {
                $offset++;
                $this->skipGifSubBlocks($contents, $offset);

                continue;
            }

            if ($marker !== 0x2C || $offset + 9 > $length) {
                break;
            }

            $descriptorPacked = ord($contents[$offset + 8]);
            $offset += 9;

            if (($descriptorPacked & 0x80) !== 0) {
                $offset += 3 * (1 << (($descriptorPacked & 0x07) + 1));
            }

            $offset++;
            $this->skipGifSubBlocks($contents, $offset);
            $frames++;
        }

        return $frames;
    }

    private function skipGifSubBlocks(string $contents, int &$offset): void
    {
        $length = strlen($contents);

        while ($offset < $length) {
            $size = ord($contents[$offset++]);

            if ($size === 0 || $offset + $size > $length) {
                return;
            }

            $offset += $size;
        }
    }

    private function webpIsAnimated(string $contents): bool
    {
        $length = strlen($contents);
        $offset = 12;

        while ($offset + 8 <= $length) {
            $chunkName = substr($contents, $offset, 4);
            $chunkSize = unpack('V', substr($contents, $offset + 4, 4))[1];

            if ($chunkName === 'ANIM' || $chunkName === 'ANMF') {
                return true;
            }

            if ($chunkSize > $length - $offset - 8) {
                return false;
            }

            $offset += 8 + $chunkSize + ($chunkSize % 2);
        }

        return false;
    }

    private function outputFormat(int $imageType): string
    {
        return match ($imageType) {
            IMAGETYPE_JPEG => 'jpeg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'png',
            IMAGETYPE_WEBP => function_exists('imagewebp') ? 'webp' : 'png',
            IMAGETYPE_AVIF => function_exists('imageavif') ? 'avif' : 'png',
            default => 'png',
        };
    }

    private function extensionFor(int $imageType): string
    {
        return match ($imageType) {
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'gif',
            IMAGETYPE_WEBP => 'webp',
            IMAGETYPE_AVIF => 'avif',
            default => 'png',
        };
    }

    private function extensionForFormat(string $format): string
    {
        return match ($format) {
            'jpeg' => 'jpg',
            'png' => 'png',
            'gif' => 'gif',
            'webp' => 'webp',
            'avif' => 'avif',
        };
    }
}
