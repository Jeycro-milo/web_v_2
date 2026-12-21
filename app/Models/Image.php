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
        'alt_text',
        'description',
        'file_path',
        'file_path_2',
        'file_path_3',
        'width',
        'height',
        'width_2',
        'height_2',
        'width_3',
        'height_3',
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
        
        if (str_starts_with($filePath, 'uploads/')) {
            return '/' . $filePath;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($filePath);
    }
}
