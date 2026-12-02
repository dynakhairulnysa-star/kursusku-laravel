@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<style>
    /* CSS untuk tabel dan gambar */
    .table-dark { --bs-table-bg: rgba(10, 20, 40, 0.8); border-color: #00d2ff; }
    .table-dark th { background-color: #050814; color: #00d2ff; border-bottom: 2px solid #00d2ff; }
    .img-avatar { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 1px solid #00d2ff; }
</style>

<div class="container py-4">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-white mb-1">Daftar Kursus</h1>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Tambah Kursus</a>
    </div>

    <!-- Filter / Pencarian (Sesuaikan dengan form asli Anda jika ada) -->
    <div class="card bg-dark border-secondary shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <!-- INI TAMBAHAN KOLOM FOTO -->
                            <th class="py-3 px-3 text-center">Foto</th>
                            
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Nama</th>
                            <th class="py-3 px-3">Biaya</th>
                            <th class="py-3 px-3">Kuota</th>
                            <th class="py-3 px-3">Mulai</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <!-- INI GAMBARNYA -->
                                <td class="py-3 px-3 text-center">
                                    <img src="{{ asset('images/avatar-default.jpeg') }}" alt="Foto" class="img-avatar">
                                </td>

                                <!-- Data Bawaan Daftar Kursus -->
                                <td class="py-3 px-3">{{ $course->kode }}</td>
                                <td class="py-3 px-3">{{ $course->nama }}</td>
                                <td class="py-3 px-3">Rp {{ number_format($course->biaya, 0, ',', '.') }}</td>
                                <td class="py-3 px-3">{{ $course->kuota }}</td>
                                <td class="py-3 px-3">{{ \Carbon\Carbon::parse($course->mulai)->format('d/m/Y') }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $course->status == 'Open' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $course->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <a href="#" class="btn btn-sm btn-outline-info">Detail</a>
                                    <a href="#" class="btn btn-sm btn-outline-warning">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">Belum ada data kursus.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection