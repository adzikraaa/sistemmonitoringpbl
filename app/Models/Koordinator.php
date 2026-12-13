<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Koordinator extends Authenticatable
{
    public const NIDN_DEMO = '9900000021';

    public const EMAIL_DEMO = 'koordinator@demo.sim-pbl.test';

    protected $table = 'koordinator';

    protected $fillable = ['nama', 'email', 'password', 'nidn', 'dosen_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function dosen(): HasMany
    {
        return $this->hasMany(Dosen::class);
    }

    public function dosenUtama(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function notifikasi(): MorphMany
    {
        return $this->morphMany(Notifikasi::class, 'penerima');
    }

    public function adalahAkunDemo(): bool
    {
        return $this->nidn === self::NIDN_DEMO && $this->email === self::EMAIL_DEMO;
    }
}
