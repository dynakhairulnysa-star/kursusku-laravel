@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="mb-4">
        <p class="text-info fw-bold mb-1" style="font-family: 'Orbitron', sans-serif; letter-spacing: 1px;">STAFF DASHBOARD</p>
        <h2 class="text-white fw-bold">Halo, {{ Auth::user()->name }} 👋</h2>
        <p class="text-secondary">Ringkasan data operasional KursusKu.</p>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Total Course</p>
                    <h1 class="display-5 fw-bold text-info">{{ $totalCourse }}</h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Course Open</p>
                    <h1 class="display-5 fw-bold text-success">{{ $openCourse }}</h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Participant</p>
                    <h1 class="display-5 fw-bold text-warning">{{ $totalParticipant }}</h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Enrollment</p>
                    <h1 class="display-5 fw-bold text-danger">{{ $totalEnrollment }}</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Tabel Hak Akses -->
        <div class="col-md-7">
            <div class="card bg-dark border-secondary text-white shadow-lg h-100">
                <div class="card-body">
                    <h5 class="text-info fw-bold mb-3" style="font-family: 'Orbitron', sans-serif;">ROLE BASED ACCESS CONTROL</h5>
                    <h6 class="text-white mb-3">Hak akses {{ ucfirst(Auth::user()->role) }}</h6>
                    
                    <table class="table table-dark table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th class="text-info">FITUR</th>
                                <th class="text-info text-center">ADMIN</th>
                                <th class="text-info text-center">OPERATOR</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lihat dashboard & data operasional</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                            <tr>
                                <td>Tambah / edit Course & Participant</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                            <tr>
                                <td>Tambah Enrollment</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                            <tr>
                                <td>Delete Course & Participant</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center text-danger fw-bold">Tidak</td>
                            </tr>
                            <tr>
                                <td>Kelola akun Admin / Operator</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center text-danger fw-bold">Tidak</td>
                            </tr>
                            <tr>
                                <td>Edit profil & password sendiri</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Enrollment Terbaru -->
        <div class="col-md-5">
            <div class="card bg-dark border-secondary text-white shadow-lg h-100">
                <div class="card-body">
                    <h5 class="text-info fw-bold mb-3" style="font-family: 'Orbitron', sans-serif;">INFO PROFIL</h5>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 60px; height: 60px;">
                            <span class="fs-4">👤</span>
                        </div>
                        <div>
                            <h5 class="mb-0 text-white">{{ Auth::user()->name }}</h5>
                            <span class="badge bg-info text-dark">{{ ucfirst(Auth::user()->role) }}</span>
                        </div>
                    </div>
                    
                    <table class="table table-borderless table-sm text-white mb-0">
                        <tr>
                            <td class="text-secondary">Email</td>
                            <td>: {{ Auth::user()->email }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">Login Terakhir</td>
                            <td>: {{ now()->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="mt-4">
                        <a href="{{ route('profile') }}" class="btn btn-outline-info w-100">Lihat Profil Saya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection