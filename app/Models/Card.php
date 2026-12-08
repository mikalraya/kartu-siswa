<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Card extends Model
{
    public const AKTIF = 'aktif';

    public const HILANG = 'hilang';

    public const NONAKTIF = 'nonaktif';

    protected $fillable = ['student_id', 'uid', 'token', 'status', 'registered_at'];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::AKTIF);
    }

    /** Token acak untuk link profil, contoh: k7Qm2Xa9pLw3 */
    public static function generateToken(): string
    {
        do {
            $token = Str::random(12);
        } while (static::where('token', $token)->exists());

        return $token;
    }

    /**
     * Samakan format UID dari berbagai alat.
     * Web NFC: "04:a1:b2:c3"  |  ESP32: "04A1B2C3" / "04 A1 B2 C3"  ->  "04A1B2C3"
     */
    public static function normalizeUid(?string $uid): ?string
    {
        if ($uid === null) {
            return null;
        }

        $bersih = preg_replace('/[^0-9A-F]/', '', strtoupper($uid));

        return $bersih !== '' ? $bersih : null;
    }

    /** Ambil token dari link yang tersimpan di kartu, contoh: https://sekolah.sch.id/p/k7Qm2Xa9pLw3 */
    public static function tokenFromUrl(?string $url): ?string
    {
        if (! $url || ! preg_match('#/p/([A-Za-z0-9]{6,40})/?$#', parse_url($url, PHP_URL_PATH) ?? '', $m)) {
            return null;
        }

        return $m[1];
    }

    /** Cari kartu aktif berdasarkan token atau UID. */
    public static function findAktif(?string $uid = null, ?string $token = null): ?self
    {
        if ($token) {
            $kartu = static::aktif()->where('token', $token)->first();
            if ($kartu) {
                return $kartu;
            }
        }

        $uid = static::normalizeUid($uid);

        return $uid ? static::aktif()->where('uid', $uid)->first() : null;
    }

    /** Link yang ditulis ke chip NFC. Selalu pakai domain final (KARTU_BASE_URL), bukan alamat sementara. */
    public function profileUrl(): string
    {
        return rtrim(config('absensi.base_url'), '/').'/p/'.$this->token;
    }
}
