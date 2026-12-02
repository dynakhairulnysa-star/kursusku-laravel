<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->latest()->get();
        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::where('status', 'open')->orderBy('name')->get();
        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(
                    fn ($query) => $query->where('participant_id', $request->participant_id)
                ),
            ],
        ], [
            'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        $data['status'] = 'registered';
        Enrollment::create($data);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment berhasil disimpan.');
    }

    // ==========================================
    // TAMBAHAN UAS: PENDAFTARAN PUBLIK (VISITOR)
    // ==========================================

    public function publicCreate()
    {
        $courses = Course::where('status', 'open')->orderBy('name')->get();
        return view('enrollments.public', compact('courses'));
    }

    public function publicStore(Request $request)
    {
        // 1. Validasi Server-side (Termasuk cek Course harus 'open')
        $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(function ($query) {
                    $query->where('status', 'open'); // <-- Mencegah daftar ke course closed
                }),
            ],
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'course_id.exists' => 'Course yang dipilih tidak tersedia atau sudah ditutup.',
        ]);

        // 2. Cek Participant berdasarkan Email
        $participant = Participant::where('email', $request->email)->first();

        if ($participant) {
            // Jika email LAMA, cek apakah dia upload foto baru
            if ($request->hasFile('photo')) {
                // Hapus foto lama jika ada
                if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
                    Storage::disk('public')->delete($participant->photo);
                }
                // Simpan foto baru
                $participant->photo = $request->file('photo')->store('participants', 'public');
                $participant->save();
            }
        } else {
            // Jika email BARU, buat participant baru
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('participants', 'public');
            }

            $participant = Participant::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'photo' => $photoPath,
            ]);
        }

        // 3. Cek Duplikasi Course
        $exists = Enrollment::where('participant_id', $participant->id)
                            ->where('course_id', $request->course_id)
                            ->exists();

        if ($exists) {
            return back()->withErrors(['email' => 'Peserta dengan email ini sudah terdaftar di course tersebut.']);
        }

        // 4. Simpan Enrollment
        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $request->course_id,
            'status' => 'registered',
        ]);

        return back()->with('success', 'Pendaftaran berhasil!');
    }
}