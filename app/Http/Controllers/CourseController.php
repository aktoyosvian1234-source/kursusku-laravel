<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /** READ (daftar, pencarian, filter, pagination) */
    public function index(Request $request)
    {
        // Mengambil kata kunci pencarian
        $q = trim($request->query('q', ''));

        // Mengambil filter status
        $status = $request->query('status');

        // Membatasi pilihan status yang diperbolehkan
        if (!in_array($status, ['open', 'closed', 'draft'])) {
            $status = null;
        }

        // Membuat query data kursus
        $query = Course::query();

        // Pencarian berdasarkan kode atau nama kursus
        if ($q !== '') {
            $query->where(function ($search) use ($q) {
                $search->where('code', 'like', "%{$q}%")
                       ->orWhere('name', 'like', "%{$q}%");
            });
        }

        // Filter berdasarkan status
        if ($status !== null) {
            $query->where('status', $status);
        }

        // Pagination 10 data setiap halaman
        $courses = $query->latest()
                         ->paginate(10)
                         ->withQueryString();

        // Statistik seluruh data kursus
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

    /** CREATE (form) */
    public function create()
    {
        return view('courses.create');
    }

    /** CREATE (simpan) */
    public function store(StoreCourseRequest $request)
    {
        Course::create($request->validated());

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    /** READ (detail) */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /** UPDATE (form) */
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /** UPDATE (simpan) */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    /** DELETE */
    public function destroy(Course $course)
    {
        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}
