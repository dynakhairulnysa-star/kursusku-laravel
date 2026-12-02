<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

    public function dashboard()
    {
        $totalCourse = Course::count();
        $openCourse = Course::where('status', 'open')->count();
        $totalParticipant = Participant::count();
        $totalEnrollment = Enrollment::count();

        return view('auth.dashboard', compact('totalCourse', 'openCourse', 'totalParticipant', 'totalEnrollment'));
    }

    public function profile()
    {
        return view('auth.profile');
    }

    // FUNGSI DIPERBAIKI: Nama variabel disesuaikan dengan form Blade Anda
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_saat_ini' => 'required|current_password', // Dicek apakah password lama benar
            'password_baru' => 'required|min:8', // Password baru minimal 8 karakter
        ], [
            'password_saat_ini.current_password' => 'Password saat ini salah.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
        ]);

        // Update password ke database
        $request->user()->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    // FUNGSI DIPERBAIKI: Menambahkan flash message saat logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Tambahan ->with('success', ...) agar muncul pesan di halaman login
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}