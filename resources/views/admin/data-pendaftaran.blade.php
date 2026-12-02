@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5" style="min-height: 70vh; max-width: 1300px; margin: 0 auto;">
    
    <div class="mb-4 d-flex justify-content-between align-items-end w-100">
        <div>
            <h2 class="text-white mb-1">Data Pendaftaran</h2>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary fw-bold px-3 py-2">+ Tambah Pendaftaran</a>
    </div>
    
    <div class="card bg-dark bg-opacity-75 text-white shadow border-secondary w-100">
        <div class="card-body p-0">
            <table class="table table-dark table-hover align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="py-3 px-4 border-bottom border-secondary">No</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Nama Peserta</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Course yang Diambil</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Status</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Tanggal Daftar</th>
                        <th class="py-3 px-4 border-bottom border-secondary text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $index => $p)
                    <tr>
                        <td class="px-4">{{ $index + 1 }}</td>
                        <td class="px-4">{{ $p->participant->name ?? '-' }}</td>
                        <td class="px-4">{{ $p->course->nama_course ?? $p->course->name ?? '-' }}</td>
                        <td class="px-4">
                            <span class="badge bg-success">
                                {{ ucfirst($p->status ?? 'Registered') }}
                            </span>
                        </td>
                        <td class="px-4">{{ $p->created_at->format('d M Y H:i') }}</td>
                        
                        <!-- KOLOM AKSI: Hanya Detail Saja -->
                        <td class="px-4 text-center">
                            <a href="#" class="btn btn-outline-info btn-sm">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada data pendaftaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection