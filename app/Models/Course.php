<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'image',
        'logo',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'fee' => 'decimal:2',
            'quota' => 'integer',
        ];
    }

    // Satu kursus dapat memiliki banyak pendaftaran
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // Relasi banyak ke banyak dengan peserta melalui enrollments
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(
            Participant::class,
            'enrollments'
        )->withPivot('enrolled_at', 'status')
         ->withTimestamps();
    }
}
