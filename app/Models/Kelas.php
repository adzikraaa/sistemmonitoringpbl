<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    public const NAMA_DEMO_PBL = 'SIB Demo PBL';

    protected $table = 'kelas';

    protected $fillable = ['nama_kelas', 'prodi', 'periode_id', 'is_aktif'];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(Mahasiswa::class);
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function kelompok(): HasMany
    {
        return $this->hasMany(Kelompok::class);
    }

    public function dosenPengampu(): HasMany
    {
        return $this->hasMany(DosenPengampu::class);
    }

    public function scopeDapatDipilihDosen(Builder $query, Dosen $dosen, int|string|null $periodeId): Builder
    {
        return $query->where('is_aktif', true)
            ->whereRelation('periode', 'is_aktif', true)
            ->when(is_numeric($periodeId), fn (Builder $query) => $query->where('periode_id', $periodeId))
            ->where(fn (Builder $query) => $query
                ->whereHas('dosenPengampu', fn (Builder $pengampu) => $pengampu->where('dosen_id', $dosen->id))
                ->orWhereHas('kelompok', fn (Builder $kelompok) => $kelompok->where('dosen_id', $dosen->id)));
    }
}
