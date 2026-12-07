<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    public static function url(?string $filePath): ?string
    {
        if (!$filePath) {
            return null;
        }
        
        // Si la ruta comienza con uploads/, es una imagen pública
        if (str_starts_with($filePath, 'uploads/')) {
            return '/' . $filePath;
        }
        
        // Si no, usar Storage
        return Storage::url($filePath);
    }
}
