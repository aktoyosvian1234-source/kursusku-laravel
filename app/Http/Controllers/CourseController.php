<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Menampilkan daftar kursus.
     */
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));
        $status = $request->query('status');

        if (!in_array($status, ['open', 'closed', 'draft'])) {
            $status = null;
        }

        $query = Course::query();

        if ($q !== '') {
            $query->where(function ($search) use ($q) {
                $search->where('code', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%");
            });
        }

        if ($status !== null) {
            $query->where('status', $status);
        }

        $courses = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'  => Course::count(),
            'open'   => Course::where('status', 'open')->count(),
            'draft'  => Course::where('status', 'draft')->count(),
            'closed' => Course::where('status', 'closed')->count(),
        ];

        return view('courses.index', compact(
            'courses',
            'stats',
            'q',
            'status'
        ));
    }

    /**
     * Menampilkan halaman tambah kursus.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Menyimpan kursus baru.
     */
    public function store(StoreCourseRequest $request)
    {
        $course = Course::create($request->validated());

        ActivityLogger::log(
            'create',
            'Admin menambahkan kursus: ' . $course->name .
            ' (' . $course->code . ').',
            Course::class,
            $course->id
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kursus.
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /**
     * Menampilkan halaman edit kursus.
     */
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * Memperbarui data kursus beserta foto dan logo.
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        $validated = $request->validated();

        // Simpan lokasi file lama.
        $oldImage = $course->image;
        $oldLogo = $course->logo;

        // Jangan mengubah file jika pengguna tidak mengunggah file baru.
        unset($validated['image'], $validated['logo']);

        // Upload foto kursus baru jika tersedia.
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('courses/images', 'public');
        }

        // Upload logo kursus baru jika tersedia.
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('courses/logos', 'public');
        }

        // Perbarui data kursus.
        $course->update($validated);

        // Hapus foto lama hanya jika foto berhasil diganti.
        if (
            $request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $course->image
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        // Hapus logo lama hanya jika logo berhasil diganti.
        if (
            $request->hasFile('logo') &&
            $oldLogo &&
            $oldLogo !== $course->logo
        ) {
            Storage::disk('public')->delete($oldLogo);
        }

        // Catat aktivitas pembaruan kursus Admin.
        ActivityLogger::log(
            'update',
            'Admin memperbarui kursus: ' . $course->name .
            ' (' . $course->code . ').',
            Course::class,
            $course->id
        );

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    /**
     * Menghapus kursus.
     */
    public function destroy(Course $course)
    {
        $courseName = $course->name;
        $courseCode = $course->code;
        $courseId = $course->id;

        // Hapus file foto dan logo dari storage.
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        if ($course->logo) {
            Storage::disk('public')->delete($course->logo);
        }

        $course->delete();

        ActivityLogger::log(
            'delete',
            'Admin menghapus kursus: ' . $courseName .
            ' (' . $courseCode . ').',
            Course::class,
            $courseId
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}
