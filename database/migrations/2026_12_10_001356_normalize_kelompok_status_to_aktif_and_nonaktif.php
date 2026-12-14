<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyamakan status kelompok agar hanya menggunakan Aktif dan Nonaktif.
     */
    public function up(): void
    {
        if (! Schema::hasTable('kelompok') || ! Schema::hasColumn('kelompok', 'status')) {
            return;
        }

        DB::table('kelompok')
            ->whereRaw("LOWER(TRIM(COALESCE(status, ''))) IN ('', 'aktif')")
            ->update(['status' => 'Aktif']);

        DB::table('kelompok')
            ->whereNotIn('status', ['Aktif', 'Nonaktif'])
            ->update(['status' => 'Nonaktif']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak ada rollback data karena status lama (Draft/Ditangguhkan) disatukan ke Nonaktif.
    }
};
