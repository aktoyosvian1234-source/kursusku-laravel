
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel participants
            $table->foreignId('participant_id')
                ->constrained('participants')
                ->cascadeOnDelete();

            // Relasi ke tabel courses
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            // Informasi pendaftaran
            $table->date('enrolled_at')
                ->comment('Tanggal peserta melakukan pendaftaran');

            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled'
            ])->default('pending');

            // Mencegah peserta mendaftar dua kali pada kursus yang sama
            $table->unique(
                ['participant_id', 'course_id'],
                'enrollments_participant_course_unique'
            );

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
