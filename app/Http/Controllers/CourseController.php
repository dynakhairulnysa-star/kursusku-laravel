<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request; // <-- Tambahan import untuk Request

class CourseController extends Controller
{
    public function index(Request $request) // <-- Tambahan Request $request
    {
        // 1. Ambil input search (q) dan filter status dari URL
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));
        
        // 2. Tentukan status apa saja yang diizinkan
        $allowedStatuses = ['open', 'closed', 'draft'];

        // 3. Query Database dengan fitur Search, Filter, dan Pagination
        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, $allowedStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('name')
            ->paginate(10) // <-- Maksimal 10 data per halaman
            ->withQueryString(); // <-- Menjaga parameter q & status saat pindah halaman

        // 4. Kirim data ke view
        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        Course::create($request->validated());
        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());
        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        // ==========================================
        // TAMBAHAN UAS: CEK ROLE (ADMIN / OPERATOR)
        // ==========================================
        if (auth()->user()->role === 'operator') {
            abort(403, 'Akses Ditolak: Operator tidak diizinkan menghapus data.');
        }

        $course->delete();
        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}