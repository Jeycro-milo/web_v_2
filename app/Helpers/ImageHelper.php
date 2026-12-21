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
        
        if (str_starts_with($filePath, 'uploads/')) {
            return '/' . $filePath;
        }

        return Storage::disk('public')->url($filePath);
    }
}
