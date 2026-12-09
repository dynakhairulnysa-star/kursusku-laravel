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

    // ==========================================
    // TAMBAHAN UAS P16: EDIT & UPDATE PESERTA
    // ==========================================
    public function editPeserta(Participant $participant)
    {
        return view('admin.edit-peserta', compact('participant'));
    }

    public function updatePeserta(Request $request, Participant $participant)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'nullable|string|max:20',
        ]);

        $participant->update($request->only('name', 'email', 'phone'));

        return redirect()->route('admin.peserta')->with('success', 'Data peserta berhasil diupdate.');
    }
}