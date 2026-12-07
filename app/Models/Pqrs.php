<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pqrs extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'email',
        'subject',
        'message',
        'status',
        'status_changed_at',
        'handled_by',
    ];

    protected $casts = [
        'status_changed_at' => 'datetime',
    ];

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
