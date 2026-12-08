<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvEntry extends Model
{
    public const TYPES = [
        'pendidikan' => 'Pendidikan',
        'pengalaman' => 'Pengalaman & PKL',
        'organisasi' => 'Organisasi',
        'prestasi' => 'Prestasi',
        'keahlian' => 'Keahlian',
    ];

    protected $fillable = ['student_id', 'type', 'title', 'subtitle', 'period', 'description', 'sort'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
