<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // <-- WAJIB TAMBAH INI UNTUK GRAFIK
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    // ==========================================
    // UPDATE UAS P16: DASHBOARD ANALYTICS
    // ==========================================
    public function dashboard()
    {
        // 4 KPI Dasar
        $totalCourse = Course::count();
        $openCourse = Course::where('status', 'open')->count();
        $totalParticipant = Participant::count();
        $totalEnrollment = Enrollment::count();

        // 3 KPI Tambahan (P16)
        // 1. Total Pendapatan
        $totalRevenue = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->sum('courses.fee');

        // 2. Rata-rata Harga Kursus
        $averageCoursePrice = Course::avg('fee') ?? 0;

        // 3. Kursus Terpopuler
        $popularCourse = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->select('courses.name', DB::raw('count(*) as total'))
            ->groupBy('courses.id', 'courses.name')
            ->orderByDesc('total')
            ->first();

        // Data untuk Grafik 1: Enrollment per Course (Top 5)
        $enrollmentPerCourse = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->select('courses.name', DB::raw('count(*) as total'))
            ->groupBy('courses.id', 'courses.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Data untuk Grafik 2: Trend Enrollment per Bulan
        $trendEnrollment = DB::table('enrollments')
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('auth.dashboard', compact(
            'totalCourse', 'openCourse', 'totalParticipant', 'totalEnrollment',
            'totalRevenue', 'averageCoursePrice', 'popularCourse',
            'enrollmentPerCourse', 'trendEnrollment'
        ));
    }

    public function profile()
    {
        return view('auth.profile');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_saat_ini' => 'required|current_password',
            'password_baru' => 'required|min:8',
        ], [
            'password_saat_ini.current_password' => 'Password saat ini salah.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}