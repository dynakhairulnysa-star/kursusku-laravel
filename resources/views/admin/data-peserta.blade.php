@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5" style="min-height: 70vh;">
    
    <!-- Judul & Sub-judul (Sama seperti halaman Kursus) -->
    <div class="mb-4 d-flex justify-content-between align-items-end">
        <div>
            <h2 class="text-white mb-1">Data Peserta</h2>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <!-- Tombol Tambah (Opsional, agar layout sejajar dengan halaman Kursus) -->
        <a href="#" class="btn btn-primary fw-bold px-3 py-2">
            + Tambah Peserta
        </a>
    </div>
    
    <!-- Card Tabel dengan efek transparan gelap -->
    <div class="card bg-dark bg-opacity-75 text-white shadow border-secondary">
        <div class="card-body p-0">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="py-3 px-4 border-bottom border-secondary">No</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Foto Profil</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Nama</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Email</th>
                        <th class="py-3 px-4 border-bottom border-secondary">No. HP</th>
                        <th class="py-3 px-4 border-bottom border-secondary text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesertas as $index => $p)
                    <tr>
                        <td class="px-4">{{ $index + 1 }}</td>
                        <td class="px-4">
                            @if($p->photo)
                                <img src="{{ asset('storage/' . $p->photo) }}" width="45" height="45" style="border-radius: 50%; object-fit: cover; border: 2px solid #334155;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($p->name) }}&background=0D8ABC&color=fff" width="45" height="45" style="border-radius: 50%; border: 2px solid #334155;">
                            @endif
                        </td>
                        <td class="px-4">{{ $p->name }}</td>
                        <td class="px-4">{{ $p->email }}</td>
                        <td class="px-4">{{ $p->phone ?? '-' }}</td>
                        
                        <!-- AKSI: Tombol dibuat OUTLINE agar sama seperti halaman Kursus -->
                        <td class="px-4 text-center">
                            <a href="#" class="btn btn-outline-info btn-sm">Detail</a>
                            <a href="#" class="btn btn-outline-warning btn-sm">Edit</a>

                            @if(auth()->user()->role === 'admin')
                                <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada data peserta.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection