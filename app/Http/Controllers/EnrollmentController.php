<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    // Menampilkan laporan seluruh pendaftaran
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    // Menampilkan formulir pendaftaran
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('courses'));
    }

    // Menyimpan pendaftaran peserta
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
        ]);

        DB::transaction(function () use ($validated) {

            $course = Course::whereKey($validated['course_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($course->status !== 'open') {
                throw ValidationException::withMessages([
                    'course_id' => 'Kursus ini belum dibuka untuk pendaftaran.',
                ]);
            }

            $participant = Participant::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                ]
            );

            // Memeriksa pendaftaran duplikat
            $alreadyRegistered = Enrollment::where(
                'participant_id',
                $participant->id
            )->where('course_id', $course->id)->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'course_id' => 'Anda sudah terdaftar pada kursus ini.',
                ]);
            }

            // Menghitung kursi yang sudah digunakan
            $usedSeats = Enrollment::where('course_id', $course->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();

            if ($usedSeats >= $course->quota) {
                throw ValidationException::withMessages([
                    'course_id' => 'Maaf, kuota kursus sudah penuh.',
                ]);
            }

            // Menyimpan data enrollment
            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $course->id,
                'enrolled_at' => now()->toDateString(),
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('enrollments.create')
            ->with(
                'success',
                'Pendaftaran berhasil disimpan. Status pendaftaran: pending.'
            );
    }

    // Mengecek ketersediaan kursi kursus
    public function availability(Course $course)
    {
        $usedSeats = Enrollment::where('course_id', $course->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $remaining = max(0, $course->quota - $usedSeats);

        return response()->json([
            'course' => $course->name,
            'quota' => $course->quota,
            'registered' => $usedSeats,
            'remaining' => $remaining,
            'status' => $course->status,
        ]);
    }
}
