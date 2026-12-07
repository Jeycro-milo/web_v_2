<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PendingRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'activation_code',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Activa la cuenta: actualiza usuario existente (registro nuevo) o lo crea (registro antiguo).
     */
    public function activate(): User
    {
        $user = User::where('email', $this->email)->first();

        if ($user) {
            $user->update([
                'name' => $this->name,
                'password' => $this->password,
                'is_active' => true,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }

        $this->delete();

        return $user->fresh();
    }

    /**
     * Verificar si el código es válido
     */
    public function isCodeValid(string $code): bool
    {
        return $this->activation_code === $code && 
               ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
