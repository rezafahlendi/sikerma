<?php

namespace App\Models;

class Target extends SikermaModel
{
    protected $table = 'tb_target';

    protected $primaryKey = 'id_target';

    protected $casts = [
        'tahun' => 'integer',
        'mou' => 'integer',
        'moa' => 'integer',
        'ia' => 'integer',
        'aktif' => 'integer',
        'perpanjangan' => 'integer',
        'kadaluarsa' => 'integer',
        'tidak_aktif' => 'integer',
    ];

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_users');
    }

    public function details()
    {
        return $this->hasMany(TargetDetail::class, 'id_target', 'id_target');
    }
}
