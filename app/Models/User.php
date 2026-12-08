<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ADMIN = 'admin';

    public const GURU = 'guru';

    public const SISWA = 'siswa';

    /** Data siswa milik akun ini (hanya untuk role siswa). */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /** Data siswa milik akun yang sedang login. Akun siswa yang belum terhubung ke data siswa ditolak. */
    public function studentOrFail(): Student
    {
        return $this->student ?? abort(403, 'Akun ini belum terhubung ke data siswa. Hubungi admin.');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ADMIN;
    }

    public function isSiswa(): bool
    {
        return $this->role === self::SISWA;
    }

    /** Halaman pertama setelah login: siswa ke halaman "Kartu saya", guru & admin ke rekap absensi. */
    public function homeUrl(): string
    {
        return $this->isSiswa() ? route('saya.beranda') : route('dashboard');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
