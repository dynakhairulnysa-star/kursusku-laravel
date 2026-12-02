@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<style>
    /* 1. Memperbaiki warna teks input agar terlihat di background gelap */
    .form-control::placeholder {
        color: #adb5bd !important; 
    }
    .form-control, .form-select {
        color: #ffffff !important; 
    }
    .form-control:focus, .form-select:focus {
        background-color: #343a40 !important;
        color: #ffffff !important;
    }

    /* 2. Custom CSS agar tombol pagination Bootstrap cocok dengan tema gelap neon */
    .pagination .page-link {
        background-color: rgba(0, 0, 0, 0.5) !important;
        border-color: #00d2ff !important;
        color: #00d2ff !important;
        margin: 0 3px;
        border-radius: 5px;
    }
    .pagination .page-item.active .page-link {
        background-color: #ff007f !important;
        border-color: #ff007f !important;
        color: #fff !important;
        box-shadow: 0 0 10px #ff007f;
    }
    .pagination .page-link:hover {
        background-color: #00d2ff !important;
        color: #000 !important;
    }
    .pagination .page-item.disabled .page-link {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border-color: #444 !important;
        color: #888 !important;
    }
</style>

<div class="container py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-white">Daftar Kursus</h1>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Tambah Kursus
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- ================= FORM SEARCH & FILTER ================= -->
    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-4 align-items-center">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ $search }}" class="form-control bg-dark border-secondary" placeholder="Cari kode atau nama kursus...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select bg-dark border-secondary">
                <option value="">Semua Status</option>
                <option value="open" @selected($status === 'open')>Open</option>
                <option value="closed" @selected($status === 'closed')>Closed</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
        </div>
        <!-- Tombol sejajar ke samping -->
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Cari Data</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-light flex-fill">Reset</a>
        </div>
    </form>
    <!-- ======================================================= -->

    <div class="card custom-card shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Nama</th>
                            <th class="py-3 px-3">Biaya</th>
                            <th class="py-3 px-3">Kuota</th>
                            <th class="py-3 px-3">Mulai</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td class="py-3 px-3">{{ $course->code }}</td>
                                <td class="py-3 px-3">{{ $course->name }}</td>
                                <td class="py-3 px-3">Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                                <td class="py-3 px-3">{{ $course->quota }}</td>
                                <td class="py-3 px-3">{{ $course->start_date->format('d/m/Y') }}</td>
                                <td class="py-3 px-3">{{ ucfirst($course->status) }}</td>
                                <td class="py-3 px-3">
                                    <div class="d-flex gap-2 flex-wrap justify-content-center">
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                        
                                        <!-- ========================================== -->
                                        <!-- TAMBAHAN UAS: SEMBUNYIKAN TOMBOL HAPUS UNTUK OPERATOR -->
                                        <!-- ========================================== -->
                                        @if(auth()->check() && auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Hapus kursus ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
                                        <!-- ========================================== -->
                                        
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-white">
                                    Tidak ada kursus yang sesuai pencarian/filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= PAGINATION & INFO ================= -->
    <div class="d-flex justify-content-between align-items-center mt-4 text-white">
        <div class="text-secondary">
            Menampilkan {{ $courses->firstItem() ?? 0 }} - {{ $courses->lastItem() ?? 0 }} dari {{ $courses->total() }} data
        </div>
        <div>
            {{ $courses->links('pagination::bootstrap-5') }}
        </div>
    </div>
    <!-- ======================================================= -->

</div>
@endsection