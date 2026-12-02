<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Enrollment;

class AdminController extends Controller
{
    // Fungsi untuk halaman Data Peserta
    public function dataPeserta()
    {
        $pesertas = Participant::latest()->get(); 
        return view('admin.data-peserta', compact('pesertas'));
    }

    // Fungsi untuk halaman Data Pendaftaran
    public function dataPendaftaran()
    {
        $pendaftarans = Enrollment::with(['participant', 'course'])->latest()->get();
        return view('admin.data-pendaftaran', compact('pendaftarans'));
    }
}