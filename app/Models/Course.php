<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth; // <-- Gunakan Facade Auth
use App\Models\AuditLog;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    // ==========================================
    // TAMBAHAN UAS P16: AUDIT LOG OTOMATIS
    // ==========================================
    protected static function booted()
    {
        static::created(function ($course) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->name ?? 'System',
                'role' => Auth::user()->role ?? 'system',
                'action' => 'CREATE',
                'module' => 'Course',
                'record_id' => $course->id,
                'description' => 'Menambahkan Course ' . $course->name,
                'ip_address' => request()->ip(), // <-- DIPERBAIKI
            ]);
        });

        static::updated(function ($course) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->name ?? 'System',
                'role' => Auth::user()->role ?? 'system',
                'action' => 'UPDATE',
                'module' => 'Course',
                'record_id' => $course->id,
                'description' => 'Mengubah Course ' . $course->name,
                'ip_address' => request()->ip(), // <-- DIPERBAIKI
            ]);
        });

        static::deleted(function ($course) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->name ?? 'System',
                'role' => Auth::user()->role ?? 'system',
                'action' => 'DELETE',
                'module' => 'Course',
                'record_id' => $course->id,
                'description' => 'Menghapus Course ' . $course->name,
                'ip_address' => request()->ip(), // <-- DIPERBAIKI
            ]);
        });
    }
}