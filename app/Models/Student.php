<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'nis', 'name', 'kelas', 'jurusan', 'angkatan', 'photo_path',
        'headline', 'bio', 'email', 'is_public', 'show_grades',
        'phone', 'birth_date', 'address', 'parent_name', 'parent_phone',
    ];

    // Data privat tidak ikut saat model diubah ke array/JSON.
    protected $hidden = ['phone', 'birth_date', 'address', 'parent_name', 'parent_phone'];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'show_grades' => 'boolean',
            'birth_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }

    public function activeCard(): HasOne
    {
        return $this->hasOne(Card::class)->where('status', Card::AKTIF)->latest('id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function cvEntries(): HasMany
    {
        return $this->hasMany(CvEntry::class)->orderBy('sort');
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class)->orderBy('sort');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function aiRecommendations(): HasMany
    {
        return $this->hasMany(AiRecommendation::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class)->orderBy('semester')->orderBy('subject');
    }

    /**
     * Rekap nilai per semester dari relasi grades yang sudah dimuat.
     *
     * @return Collection<int, array{semester: int, rata: float, jumlah: int, nilai: Collection<int, Grade>}>
     */
    public function gradeSummary(): Collection
    {
        return $this->grades
            ->groupBy('semester')
            ->map(fn (Collection $nilai, int $semester) => [
                'semester' => $semester,
                'rata' => round($nilai->avg('score'), 1),
                'jumlah' => $nilai->count(),
                'nilai' => $nilai->values(),
            ])
            ->sortKeys();
    }

    /** Rata-rata semua nilai, atau null kalau belum ada nilai. */
    public function averageScore(): ?float
    {
        return $this->grades->isEmpty() ? null : round($this->grades->avg('score'), 1);
    }

    /** Inisial nama untuk avatar saat belum ada foto. */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn ($kata) => Str::upper(Str::substr($kata, 0, 1)))
            ->implode('');
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? Storage::disk('public')->url($this->photo_path) : null;
    }
}
