<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Device extends Model
{
    protected $fillable = ['name', 'location', 'api_token', 'is_active', 'last_seen_at'];

    protected $hidden = ['api_token'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    /**
     * Buat alat baru. Mengembalikan [device, token_asli].
     * Token asli hanya terlihat sekali; yang disimpan di database hanya hash-nya.
     */
    public static function register(string $name, ?string $location = null, ?string $plainToken = null): array
    {
        $plainToken ??= Str::random(40);

        $device = static::create([
            'name' => $name,
            'location' => $location,
            'api_token' => hash('sha256', $plainToken),
        ]);

        return [$device, $plainToken];
    }

    public static function findByToken(?string $plainToken): ?self
    {
        if (! $plainToken) {
            return null;
        }

        return static::where('api_token', hash('sha256', $plainToken))
            ->where('is_active', true)
            ->first();
    }
}
