<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\AuditLog; // <-- Tambahan untuk Audit Log

class Participant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo', // (Ini sudah ada dari UAS sebelumnya)
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    // ==========================================
    // TAMBAHAN UAS P16: AUDIT LOG OTOMATIS
    // ==========================================
    protected static function booted()
    {
        static::created(function ($participant) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name ?? 'System',
                'role' => auth()->user()->role ?? 'system',
                'action' => 'CREATE',
                'module' => 'Participant',
                'record_id' => $participant->id,
                'description' => 'Menambahkan Participant ' . $participant->name,
                'ip_address' => request()->ip(),
            ]);
        });

        static::updated(function ($participant) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name ?? 'System',
                'role' => auth()->user()->role ?? 'system',
                'action' => 'UPDATE',
                'module' => 'Participant',
                'record_id' => $participant->id,
                'description' => 'Mengubah Participant ' . $participant->name,
                'ip_address' => request()->ip(),
            ]);
        });

        static::deleted(function ($participant) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name ?? 'System',
                'role' => auth()->user()->role ?? 'system',
                'action' => 'DELETE',
                'module' => 'Participant',
                'record_id' => $participant->id,
                'description' => 'Menghapus Participant ' . $participant->name,
                'ip_address' => request()->ip(),
            ]);
        });
    }
}