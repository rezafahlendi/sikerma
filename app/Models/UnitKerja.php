<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitKerja extends SikermaModel
{
    protected $table = 'tb_unit_kerja';

    protected $primaryKey = 'id_unit_kerja';

    protected $casts = [
        'is_active' => 'boolean',
        'source_last_sync' => 'datetime',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'id_unit_parent', 'id_unit_kerja');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'id_unit_parent', 'id_unit_kerja');
    }

    public function simren(): HasMany
    {
        return $this->hasMany(UnitKerjaSimren::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function kerjasama(): HasMany
    {
        return $this->hasMany(Kerjasama::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function kerjasamaUsulan(): HasMany
    {
        return $this->hasMany(KerjasamaUsulan::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function kerjasamaAnggota(): HasMany
    {
        return $this->hasMany(KerjasamaAnggota::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function target(): HasMany
    {
        return $this->hasMany(Target::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function pencairan(): HasMany
    {
        return $this->hasMany(Pencairan::class, 'id_unit_kerja', 'id_unit_kerja');
    }
}
