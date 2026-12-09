@extends('layouts.app')

@section('title', 'Audit Log Aktivitas')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-white mb-1" style="font-family: 'Orbitron', sans-serif; color: #00d2ff;">AUDIT LOG AKTIVITAS</h1>
            <p class="text-secondary mb-0">Catatan otomatis semua aktivitas Admin dan Operator.</p>
        </div>
    </div>

    <!-- FORM FILTER AUDIT LOG -->
    <form method="GET" action="{{ route('audit-logs.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="search" name="q" value="{{ $search ?? '' }}" class="form-control bg-dark text-white border-secondary" placeholder="Cari nama user atau deskripsi...">
        </div>
        <div class="col-md-3">
            <select name="module" class="form-select bg-dark text-white border-secondary">
                <option value="">Semua Module</option>
                <option value="Course" @selected(($module ?? '') === 'Course')>Course</option>
                <option value="Participant" @selected(($module ?? '') === 'Participant')>Participant</option>
                <option value="Enrollment" @selected(($module ?? '') === 'Enrollment')>Enrollment</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="action" class="form-select bg-dark text-white border-secondary">
                <option value="">Semua Action</option>
                <option value="CREATE" @selected(($action ?? '') === 'CREATE')>CREATE</option>
                <option value="UPDATE" @selected(($action ?? '') === 'UPDATE')>UPDATE</option>
                <option value="DELETE" @selected(($action ?? '') === 'DELETE')>DELETE</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-light w-100">Reset</a>
        </div>
    </form>

    <div class="card bg-dark border-info shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="py-3 px-3 text-info">Waktu</th>
                            <th class="py-3 px-3 text-info">User</th>
                            <th class="py-3 px-3 text-info">Role</th>
                            <th class="py-3 px-3 text-info text-center">Action</th>
                            <th class="py-3 px-3 text-info">Module</th>
                            <th class="py-3 px-3 text-info">Description</th>
                            <th class="py-3 px-3 text-info">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td class="py-3 px-3 text-secondary" style="font-size: 0.85rem;">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="py-3 px-3 fw-bold text-white">{{ $log->user_name }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $log->role === 'admin' ? 'bg-primary' : 'bg-warning text-dark' }}">
                                        {{ ucfirst($log->role) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if($log->action == 'CREATE')
                                        <span class="badge bg-success">CREATE</span>
                                    @elseif($log->action == 'UPDATE')
                                        <span class="badge bg-info text-dark">UPDATE</span>
                                    @elseif($log->action == 'DELETE')
                                        <span class="badge bg-danger">DELETE</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-white">{{ $log->module }}</td>
                                <td class="py-3 px-3 text-secondary">{{ $log->description }}</td>
                                <td class="py-3 px-3 text-secondary">{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        {{ $logs->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection