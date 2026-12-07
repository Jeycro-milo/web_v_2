<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Image extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $casts = [
        'published_at' => 'date',
    ];

    protected $fillable = [
        'event_id',
        'title',
        'description',
        'file_path',
        'file_path_2',
        'file_path_3',
        'published_at',
        'uploaded_by',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getImageUrl(?string $filePath): ?string
    {
        if (!$filePath) {
            return null;
        }
        
        // Si la ruta comienza con uploads/, es una imagen pública
        if (str_starts_with($filePath, 'uploads/')) {
            return '/' . $filePath;
        }
        
        // Si no, usar Storage
        return \Illuminate\Support\Facades\Storage::url($filePath);
    }
}
