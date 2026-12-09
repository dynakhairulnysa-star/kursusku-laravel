@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card bg-dark text-white border-info shadow-lg" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header border-info text-info fw-bold" style="font-family: 'Orbitron', sans-serif; font-size: 1.2rem;">
            EDIT DATA PESERTA
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.peserta.update', $participant->id) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="text-secondary mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $participant->name) }}" class="form-control bg-dark text-white border-secondary" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="text-secondary mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $participant->email) }}" class="form-control bg-dark text-white border-secondary" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                
                <div class="mb-4">
                    <label class="text-secondary mb-1">No. HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $participant->phone) }}" class="form-control bg-dark text-white border-secondary">
                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
                    <a href="{{ route('admin.peserta') }}" class="btn btn-outline-light w-100">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection