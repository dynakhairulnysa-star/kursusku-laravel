@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')
<div class="container py-4">
    <!-- Header Halaman -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-white fw-bold">Laporan Enrollment KursusKu</h1>
            <p class="text-secondary mb-0">Data pendaftaran peserta dari MySQL.</p>
        </div>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary fw-bold px-4 py-2">
            + Tambah Pendaftaran
        </a>
    </div>

    <!-- Alert Sukses -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Card Tabel -->
    <div class="card custom-card shadow-lg border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <!-- Menggunakan text-white dan fw-bolder agar judul tebal dan terang -->
                            <th class="py-3 px-4 text-white fw-bolder" style="width: 25%;">Peserta</th>
                            <th class="py-3 px-4 text-white fw-bolder" style="width: 25%;">Kursus</th>
                            <th class="py-3 px-4 text-white fw-bolder" style="width: 25%;">Tanggal Mulai</th>
                            <!-- text-center agar judul Status di tengah -->
                            <th class="py-3 px-4 text-white fw-bolder text-center" style="width: 25%;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td class="py-3 px-4 text-white fw-medium">{{ $enrollment->participant->name }}</td>
                                <td class="py-3 px-4 text-white fw-medium">{{ $enrollment->course->name }}</td>
                                <td class="py-3 px-4 text-light">
                                    {{ $enrollment->course->start_date ? $enrollment->course->start_date->format('d M Y') : '-' }}
                                </td>
                                <!-- text-center pada td agar badge status ada di tengah -->
                                <td class="py-3 px-4 text-center">
                                    <span class="badge bg-success px-3 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;">
                                        {{ ucfirst($enrollment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <em>Belum ada data pendaftaran.</em>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection