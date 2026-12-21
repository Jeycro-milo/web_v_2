<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectAlbumImage extends Model
{
    protected $fillable = [
        'section',
        'file_path',
        'alt_text',
        'sort_order',
        'width',
        'height',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(ProjectAlbum::class, 'project_album_id');
    }
}
