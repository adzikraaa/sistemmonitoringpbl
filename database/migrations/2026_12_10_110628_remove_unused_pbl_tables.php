<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('pengumpulan_deliverable');
        Schema::dropIfExists('deliverable');
        Schema::dropIfExists('penilaian_individu');
        Schema::dropIfExists('penilaian_kelompok');
        Schema::dropIfExists('milestone_kelompok');
    }

    /**
     * Recreate the tables without restoring deleted rows.
     */
    public function down(): void
    {
        Schema::create('deliverable', function (Blueprint $table) {
            $table->id();
            $table->foreignId('milestone_id')->constrained('milestone')->cascadeOnDelete();
            $table->string('nama');
            $table->unsignedTinyInteger('urutan');
            $table->timestamps();
        });

        Schema::create('milestone_kelompok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('milestone_id')->constrained('milestone')->cascadeOnDelete();
            $table->foreignId('kelompok_id')->constrained('kelompok')->cascadeOnDelete();
            $table->string('status')->default('belum dimulai');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['milestone_id', 'kelompok_id']);
        });

        Schema::create('pengumpulan_deliverable', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deliverable_id')->constrained('deliverable')->cascadeOnDelete();
            $table->foreignId('kelompok_id')->constrained('kelompok')->cascadeOnDelete();
            $table->foreignId('diunggah_oleh')->nullable()
                ->constrained('mahasiswa')->nullOnDelete();
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('status')->default('belum dimulai');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['deliverable_id', 'kelompok_id']);
        });

        Schema::create('penilaian_kelompok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_id')->constrained('kelompok')->cascadeOnDelete();
            $table->foreignId('milestone_id')->constrained('milestone')->restrictOnDelete();
            $table->decimal('nilai', 5, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['kelompok_id', 'milestone_id']);
        });

        Schema::create('penilaian_individu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->restrictOnDelete();
            $table->foreignId('kelompok_id')->constrained('kelompok')->cascadeOnDelete();
            $table->foreignId('milestone_id')->constrained('milestone')->restrictOnDelete();
            $table->decimal('nilai', 5, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'kelompok_id', 'milestone_id']);
        });
    }
};
