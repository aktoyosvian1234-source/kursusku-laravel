<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

    // Form tambah enrollment khusus Admin dan Operator
    public function adminCreate()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.admin-create', compact('courses'));
    }

    // Menyimpan enrollment dari dashboard Admin dan Operator
    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $newPhotoPath = null;
        $oldPhotoPath = null;

        // Variabel untuk pencatatan Audit Log
        $participantAction = null;
        $participantId = null;
        $enrollmentId = null;
        $courseName = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                &$newPhotoPath,
                &$oldPhotoPath,
                &$participantAction,
                &$participantId,
                &$enrollmentId,
                &$courseName
            ) {
                // Mengunci dan memeriksa kursus
                $course = Course::whereKey($validated['course_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($course->status !== 'open') {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kursus belum dibuka untuk pendaftaran.',
                    ]);
                }

                $courseName = $course->name;

                // Memeriksa akun berdasarkan email
                $user = User::where('email', $validated['email'])
                    ->lockForUpdate()
                    ->first();

                if ($user && $user->role !== 'user') {
                    throw ValidationException::withMessages([
                        'email' => 'Email tersebut digunakan oleh akun petugas.',
                    ]);
                }

                // Mencari data peserta berdasarkan email
                $participant = Participant::where(
                    'email',
                    $validated['email']
                )
                    ->lockForUpdate()
                    ->first();

                // Menentukan aktivitas CREATE atau UPDATE
                if (!$participant) {
                    $participant = new Participant();
                    $participantAction = 'CREATE';
                } else {
                    $participantAction = 'UPDATE';
                }

                // Menghubungkan akun peserta jika tersedia
                if ($user) {
                    if (
                        $participant->user_id !== null &&
                        (int) $participant->user_id !== (int) $user->id
                    ) {
                        throw ValidationException::withMessages([
                            'email' => 'Data peserta sudah terhubung dengan akun lain.',
                        ]);
                    }

                    $participant->user_id = $user->id;

                } elseif ($participant->user_id !== null) {
                    throw ValidationException::withMessages([
                        'email' => 'Data peserta sudah terhubung dengan akun lain.',
                    ]);
                }

                // Menyimpan data peserta
                $participant->name = $validated['name'];
                $participant->email = $validated['email'];
                $participant->phone = $validated['phone'];
                $participant->save();

                $participantId = $participant->id;

                // Mencegah pendaftaran kursus yang sama
                $alreadyRegistered = Enrollment::where(
                    'participant_id',
                    $participant->id
                )
                    ->where('course_id', $course->id)
                    ->exists();

                if ($alreadyRegistered) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Peserta sudah terdaftar pada kursus ini.',
                    ]);
                }

                // Menghitung kuota yang sudah digunakan
                $usedSeats = Enrollment::where('course_id', $course->id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->count();

                if ($usedSeats >= $course->quota) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kuota kursus sudah penuh.',
                    ]);
                }

                // Menyimpan foto baru jika diunggah
                if ($request->hasFile('photo')) {
                    $oldPhotoPath = $participant->photo;

                    $newPhotoPath = $request->file('photo')
                        ->store('participants', 'public');

                    if (!$newPhotoPath) {
                        throw new \RuntimeException(
                            'Foto peserta gagal disimpan.'
                        );
                    }

                    $participant->photo = $newPhotoPath;
                    $participant->save();
                }

                // Menyimpan enrollment baru
                $enrollment = Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'enrolled_at' => now()->toDateString(),
                    'status' => 'pending',
                ]);

                $enrollmentId = $enrollment->id;
            });

        } catch (\Throwable $exception) {

            // Menghapus foto baru jika transaksi gagal
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $exception;
        }

        // Menghapus foto lama setelah transaksi berhasil
        if ($newPhotoPath && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        // Mencatat aktivitas CREATE atau UPDATE Participant
        ActivityLogger::log(
            $participantAction,
            ($participantAction === 'CREATE'
                ? 'Petugas menambahkan peserta: '
                : 'Petugas memperbarui data peserta: ') .
            $validated['name'] . ' (' . $validated['email'] . ').',
            Participant::class,
            $participantId
        );

        // Mencatat aktivitas CREATE Enrollment
        ActivityLogger::log(
            'CREATE',
            'Petugas menambahkan enrollment peserta ' .
            $validated['name'] . ' pada kursus ' .
            $courseName . '.',
            Enrollment::class,
            $enrollmentId
        );

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Enrollment peserta berhasil ditambahkan.');
    }

    // Menampilkan halaman edit enrollment
    public function adminEdit(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);

        return view('enrollments.admin-edit', compact('enrollment'));
    }

    // Memperbarui status enrollment
    public function adminUpdate(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,confirmed,cancelled',
            ],
        ], [
            'status.required' => 'Status pendaftaran wajib dipilih.',
            'status.in' => 'Status pendaftaran tidak valid.',
        ]);

        $oldStatus = $enrollment->status;

        $enrollment->update([
            'status' => $validated['status'],
        ]);

        ActivityLogger::log(
            'UPDATE',
            'Petugas mengubah status enrollment peserta ' .
            ($enrollment->participant->name ?? '-') .
            ' pada kursus ' .
            ($enrollment->course->name ?? '-') .
            ' dari ' . $oldStatus .
            ' menjadi ' . $validated['status'] . '.',
            Enrollment::class,
            $enrollment->id
        );

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Status enrollment berhasil diperbarui.');
    }

    // Menghapus enrollment
    public function adminDestroy(Enrollment $enrollment)
    {
        $participantName = $enrollment->participant->name ?? '-';
        $courseName = $enrollment->course->name ?? '-';
        $enrollmentId = $enrollment->id;

        $enrollment->delete();

        ActivityLogger::log(
            'DELETE',
            'Petugas menghapus enrollment peserta ' .
            $participantName .
            ' dari kursus ' .
            $courseName . '.',
            Enrollment::class,
            $enrollmentId
        );

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Data enrollment berhasil dihapus.');
    }

    // Menampilkan formulir pendaftaran publik
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('courses'));
    }

    // Menyimpan pendaftaran peserta melalui formulir publik
    public function store(Request $request)
    {
        $loggedIn = Auth::check();

        // Validasi peserta baru
        if (!$loggedIn) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'min:3', 'max:150'],
                'email' => ['required', 'email', 'max:150'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'phone' => ['required', 'string', 'max:20'],
                'course_id' => ['required', 'integer', 'exists:courses,id'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ]);
        } else {
            // Validasi peserta yang sudah login
            $validated = $request->validate([
                'phone' => ['required', 'string', 'max:20'],
                'course_id' => ['required', 'integer', 'exists:courses,id'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ]);

            $validated['name'] = Auth::user()->name;
            $validated['email'] = Auth::user()->email;
        }

        $newPhotoPath = null;
        $oldPhotoPath = null;

        try {
            DB::transaction(function () use (
                $validated,
                $loggedIn,
                $request,
                &$newPhotoPath,
                &$oldPhotoPath
            ) {

                // Mengunci dan memeriksa kursus
                $course = Course::whereKey($validated['course_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($course->status !== 'open') {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kursus ini belum dibuka untuk pendaftaran.',
                    ]);
                }

                // Mengambil atau membuat akun dan data peserta
                if ($loggedIn) {
                    $user = User::whereKey(Auth::id())
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($user->role !== 'user') {
                        throw ValidationException::withMessages([
                            'course_id' => 'Akun administrator tidak dapat mendaftar sebagai peserta.',
                        ]);
                    }

                    $participant = Participant::where('user_id', $user->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$participant) {
                        $participant = Participant::where('email', $user->email)
                            ->lockForUpdate()
                            ->first();

                        if ($participant && $participant->user_id !== null) {
                            throw ValidationException::withMessages([
                                'email' => 'Data peserta sudah terhubung dengan akun lain.',
                            ]);
                        }

                        if (!$participant) {
                            $participant = new Participant();
                        }

                        $participant->user_id = $user->id;
                    }

                    $participant->name = $user->name;
                    $participant->email = $user->email;
                    $participant->phone = $validated['phone'];
                    $participant->save();

                } else {
                    // Memeriksa email yang sudah memiliki akun
                    $existingUser = User::where('email', $validated['email'])
                        ->lockForUpdate()
                        ->first();

                    if ($existingUser) {
                        throw ValidationException::withMessages([
                            'email' => 'Email sudah memiliki akun. Silakan login terlebih dahulu.',
                        ]);
                    }

                    // Memeriksa data participant lama
                    $participant = Participant::where(
                        'email',
                        $validated['email']
                    )->lockForUpdate()->first();

                    if ($participant && $participant->user_id !== null) {
                        throw ValidationException::withMessages([
                            'email' => 'Data peserta sudah terhubung dengan akun lain.',
                        ]);
                    }

                    // Membuat akun baru
                    $user = User::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'password' => $validated['password'],
                        'role' => 'user',
                    ]);

                    if (!$participant) {
                        $participant = new Participant();
                    }

                    $participant->user_id = $user->id;
                    $participant->name = $validated['name'];
                    $participant->email = $validated['email'];
                    $participant->phone = $validated['phone'];
                    $participant->save();
                }

                // Mencegah pendaftaran kursus yang sama
                $alreadyRegistered = Enrollment::where(
                    'participant_id',
                    $participant->id
                )
                    ->where('course_id', $course->id)
                    ->exists();

                if ($alreadyRegistered) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Anda sudah terdaftar pada kursus ini.',
                    ]);
                }

                // Menghitung kuota yang sudah digunakan
                $usedSeats = Enrollment::where('course_id', $course->id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->count();

                if ($usedSeats >= $course->quota) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Maaf, kuota kursus sudah penuh.',
                    ]);
                }

                // Menyimpan foto baru jika peserta mengunggah foto
                if ($request->hasFile('photo')) {
                    $oldPhotoPath = $participant->photo;

                    $newPhotoPath = $request->file('photo')
                        ->store('participants', 'public');

                    if (!$newPhotoPath) {
                        throw new \RuntimeException(
                            'Foto peserta gagal disimpan.'
                        );
                    }

                    $participant->photo = $newPhotoPath;
                    $participant->save();
                }

                // Menyimpan pendaftaran kursus
                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'enrolled_at' => now()->toDateString(),
                    'status' => 'pending',
                ]);
            });

        } catch (\Throwable $exception) {

            // Menghapus foto baru jika transaksi gagal
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $exception;
        }

        // Menghapus foto lama setelah foto baru berhasil disimpan
        if ($newPhotoPath && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        // Peserta baru diarahkan untuk login
        if (!$loggedIn) {
            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Pendaftaran berhasil! Akun peserta berhasil dibuat. Silakan login.'
                );
        }

        // Peserta lama tetap login
        return redirect()
            ->route('profile')
            ->with(
                'success',
                'Pendaftaran kursus berhasil ditambahkan ke akun Anda.'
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
