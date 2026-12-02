<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek dulu, kalau kolom 'role' BELUM ADA, baru buat
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('operator'); 
            });
        }

        // Cek dulu, kalau kolom 'photo' BELUM ADA, baru buat
        if (!Schema::hasColumn('participants', 'photo')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->string('photo')->nullable(); 
            });
        }
    }

    public function down(): void
    {
        // (Biarkan kosong saja untuk amannya)
    }
};