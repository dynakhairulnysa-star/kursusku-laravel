@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<style>
    .table-dark { --bs-table-bg: rgba(10, 20, 40, 0.8); border-color: #00d2ff; }
    .table-dark th { background-color: #050814; color: #00d2ff; border-bottom: 2px solid #00d2ff; }
    .form-control::placeholder { color: #adb5bd !important; }
    .form-control, .form-select { color: #ffffff !important; }
    .form-control:focus, .form-select:focus { background-color: #343a40 !important; color: #ffffff !important; }
    .pagination .page-link { background-color: rgba(0, 0, 0, 0.5) !important; border-color: #00d2ff !important; color: #00d2ff !important; margin: 0 3px; border-radius: 5px; }
    .pagination .page-item.active .page-link { background-color: #ff007f !important; border-color: #ff007f !important; color: #fff !important; box-shadow: 0 0 10px #ff007f; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-white mb-1">Daftar Kursus</h1>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        
        <!-- TOMBOL EXPORT & TAMBAH -->
        <div class="d-flex gap-2">
            <a href="{{ route('export.course.csv') }}" class="btn btn-success">Export CSV</a>
            <a href="{{ route('export.course.pdf') }}" class="btn btn-danger">Export PDF</a>
            <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Tambah Kursus</a>
        </div>
    </div>

    <!-- Form Search & Filter -->
    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-4 align-items-center">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ $search ?? '' }}" class="form-control bg-dark border-secondary" placeholder="Cari kode atau nama kursus...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select bg-dark border-secondary">
                <option value="">Semua Status</option>
                <option value="open" @selected(($status ?? '') === 'open')>Open</option>
                <option value="closed" @selected(($status ?? '') === 'closed')>Closed</option>
                <option value="draft" @selected(($status ?? '') === 'draft')>Draft</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Cari Data</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-light flex-fill">Reset</a>
        </div>
    </form>

    <div class="card bg-dark border-secondary shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                        <tr>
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
                                <td class="py-3 px-3">{{ $course->code }}</td>
                                <td class="py-3 px-3">{{ $course->name }}</td>
                                <td class="py-3 px-3">Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                                <td class="py-3 px-3">{{ $course->quota }}</td>
                                <td class="py-3 px-3">{{ $course->start_date->format('d/m/Y') }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $course->status == 'open' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($course->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="d-flex gap-2 flex-wrap justify-content-center">
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                        
                                        @if(auth()->check() && auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Hapus kursus ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">Belum ada data kursus.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4 text-white">
        <div class="text-secondary">
            Menampilkan {{ $courses->firstItem() ?? 0 }} - {{ $courses->lastItem() ?? 0 }} dari {{ $courses->total() }} data
        </div>
        <div>
            {{ $courses->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection