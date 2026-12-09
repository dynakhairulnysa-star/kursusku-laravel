@extends('layouts.app')

@section('title', 'Laporan Enrollment')

@section('content')
<style>
    .table-dark { --bs-table-bg: rgba(10, 20, 40, 0.8); border-color: #00d2ff; }
    .table-dark th { background-color: #050814; color: #00d2ff; border-bottom: 2px solid #00d2ff; }
    .img-avatar { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 1px solid #00d2ff; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-white mb-1">Laporan Enrollment</h1>
            <p class="text-secondary mb-0">Data peserta dan course terdaftar.</p>
        </div>
        
        <!-- TOMBOL EXPORT & TAMBAH -->
        <div class="d-flex gap-2">
            <a href="{{ route('export.enrollment.csv', request()->query()) }}" class="btn btn-success">Export CSV</a>
            <a href="{{ route('export.enrollment.pdf', request()->query()) }}" class="btn btn-danger">Export PDF</a>
            <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Tambah Enrollment</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card bg-dark border-secondary shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="py-3 px-3 text-center">Foto</th>
                            <th class="py-3 px-3">Participant</th>
                            <th class="py-3 px-3">Course</th>
                            <th class="py-3 px-3">Start Date</th>
                            <th class="py-3 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td class="py-3 px-3 text-center">
                                    @if($enrollment->participant->photo)
                                        <!-- Tampilkan Foto Jika Ada -->
                                        <img src="{{ asset('storage/' . $enrollment->participant->photo) }}" alt="Foto" class="img-avatar">
                                    @else
                                        <!-- Default Avatar Jika Tidak Ada Foto -->
                                        <div class="img-avatar d-flex justify-content-center align-items-center bg-secondary text-white" style="font-size: 10px;">
                                            No Img
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <strong class="text-white">{{ $enrollment->participant->name }}</strong><br>
                                    <small class="text-secondary">{{ $enrollment->participant->email }}</small>
                                </td>
                                <td class="py-3 px-3 text-white">{{ $enrollment->course->name }}</td>
                                <td class="py-3 px-3 text-secondary">{{ $enrollment->course->start_date->format('d/m/Y') }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge bg-success">{{ ucfirst($enrollment->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-secondary">Belum ada data pendaftaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection