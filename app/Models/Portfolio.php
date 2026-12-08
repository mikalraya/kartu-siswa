<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    protected $fillable = ['student_id', 'title', 'category', 'description', 'url', 'image_path', 'year', 'sort'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }
}
