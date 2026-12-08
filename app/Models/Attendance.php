<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'student_id', 'date', 'check_in_at', 'check_out_at', 'status',
        'check_in_source', 'check_out_source',
    ];

    // Kolom "date" sengaja tidak di-cast supaya tetap tersimpan "Y-m-d" (aman di SQLite & MySQL).
    protected function casts(): array
    {
        return [
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
