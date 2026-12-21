<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectAlbum extends Model
{
    public const LAYOUTS = [
        'editorial',
        'institutional',
        'gallery',
    ];

    protected $fillable = [
        'year',
        'starts_at',
        'governor_name',
        'governor_photo',
        'governor_photo_width',
        'governor_photo_height',
        'governor_description',
        'corporation_description',
        'guard_description',
        'layout',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'starts_at' => 'datetime',
            'is_current' => 'boolean',
        ];
    }

    public function scopeVisibleAt(Builder $query, ?CarbonInterface $time = null): Builder
    {
        $time ??= now();

        return $query->where(function (Builder $query) use ($time) {
            $query->whereNull('starts_at')
                ->orWhere('starts_at', '<=', $time);
        });
    }

    public static function currentAt(?CarbonInterface $time = null): ?self
    {
        $time ??= now();

        return static::query()
            ->where(function (Builder $query) use ($time) {
                $query->where('starts_at', '<=', $time)
                    ->orWhere(function (Builder $query) {
                        $query->whereNull('starts_at')
                            ->where('is_current', true);
                    });
            })
            ->orderByDesc('starts_at')
            ->orderByDesc('year')
            ->first();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectAlbumImage::class)->orderBy('sort_order');
    }

    public function corporationImages(): HasMany
    {
        return $this->images()->where('section', 'corporation');
    }

    public function governorImages(): HasMany
    {
        return $this->images()->where('section', 'gobernador');
    }

    public function guardImages(): HasMany
    {
        return $this->images()->where('section', 'guardia');
    }
}
