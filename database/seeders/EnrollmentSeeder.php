<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Participant;
use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $registrations = [
            [
                'email' => 'andi.pratama@example.com',
                'course_code' => 'WEB-101',
                'status' => 'confirmed',
            ],
            [
                'email' => 'andi.pratama@example.com',
                'course_code' => 'PHP-101',
                'status' => 'pending',
            ],
            [
                'email' => 'siti.rahmawati@example.com',
                'course_code' => 'LRV-101',
                'status' => 'confirmed',
            ],
            [
                'email' => 'budi.santoso@example.com',
                'course_code' => 'WEB-101',
                'status' => 'pending',
            ],
            [
                'email' => 'dewi.anggraini@example.com',
                'course_code' => 'SQL-101',
                'status' => 'confirmed',
            ],
            [
                'email' => 'rizky.maulana@example.com',
                'course_code' => 'JS-101',
                'status' => 'pending',
            ],
        ];

        foreach ($registrations as $registration) {
            $participant = Participant::where(
                'email',
                $registration['email']
            )->firstOrFail();

            $course = Course::where(
                'code',
                $registration['course_code']
            )->firstOrFail();

            Enrollment::updateOrCreate(
                [
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                ],
                [
                    'enrolled_at' => now()->toDateString(),
                    'status' => $registration['status'],
                ]
            );
        }
    }
}
