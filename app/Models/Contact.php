<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'position',
        'phone',
        'sort_order',
        'is_active',
    ];

    protected function telephoneLink(): Attribute
    {
        return Attribute::get(fn () => preg_replace('/[^0-9+]/', '', $this->phone) ?? '');
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $names = preg_split('/\s+/', trim($this->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $initials = array_map(fn (string $name) => mb_substr($name, 0, 1), array_slice($names, 0, 2));

            return mb_strtoupper(implode('', $initials));
        });
    }
}
