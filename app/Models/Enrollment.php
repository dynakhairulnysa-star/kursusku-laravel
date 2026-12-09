<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\AuditLog; // <-- Tambahan untuk Audit Log

class Enrollment extends Model
{
    protected $fillable = [
        'participant_id',
        'course_id',
        'status',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // ==========================================
    // TAMBAHAN UAS P16: AUDIT LOG OTOMATIS
    // ==========================================
    protected static function booted()
    {
        static::created(function ($enrollment) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name ?? 'System',
                'role' => auth()->user()->role ?? 'system',
                'action' => 'CREATE',
                'module' => 'Enrollment',
                'record_id' => $enrollment->id,
                'description' => 'Menambahkan Enrollment ID ' . $enrollment->id . ' (Course ID: ' . $enrollment->course_id . ')',
                'ip_address' => request()->ip(),
            ]);
        });

        static::updated(function ($enrollment) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name ?? 'System',
                'role' => auth()->user()->role ?? 'system',
                'action' => 'UPDATE',
                'module' => 'Enrollment',
                'record_id' => $enrollment->id,
                'description' => 'Mengubah Enrollment ID ' . $enrollment->id,
                'ip_address' => request()->ip(),
            ]);
        });

        static::deleted(function ($enrollment) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name ?? 'System',
                'role' => auth()->user()->role ?? 'system',
                'action' => 'DELETE',
                'module' => 'Enrollment',
                'record_id' => $enrollment->id,
                'description' => 'Menghapus Enrollment ID ' . $enrollment->id,
                'ip_address' => request()->ip(),
            ]);
        });
    }
}