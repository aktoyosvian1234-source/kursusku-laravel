<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'participant_id',
        'course_id',
        'enrolled_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'date',
        ];
    }

    // Setiap pendaftaran dimiliki oleh satu peserta
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    // Setiap pendaftaran terhubung dengan satu kursus
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
