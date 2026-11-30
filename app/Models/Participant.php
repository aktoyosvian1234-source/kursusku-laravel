<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Participant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    // Satu peserta dapat memiliki banyak pendaftaran
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // Satu peserta dapat mengikuti banyak kursus
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class,
            'enrollments'
        )->withPivot('enrolled_at', 'status')
         ->withTimestamps();
    }
}
