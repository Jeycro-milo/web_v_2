<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarouselItem extends Model
{
    protected $fillable = [
        'file_path',
        'original_name',
        'media_type',
        'duration_seconds',
        'position',
        'width',
        'height',
    ];

    public function carousel(): BelongsTo
    {
        return $this->belongsTo(Carousel::class);
    }
}
