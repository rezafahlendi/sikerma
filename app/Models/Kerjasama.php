<?php

namespace App\Models;

class Kerjasama extends SikermaModel
{
    protected $table = 'tb_kerjasama';

    protected $primaryKey = 'id_kerjasama';

    protected $casts = [
        'source_last_sync' => 'datetime',
        'tgl_awal' => 'date',
        'tgl_berakhir' => 'date',
        'anggaran' => 'decimal:2',
        'verif_at' => 'datetime',
        'synced_at' => 'datetime',
    ];

    public function statusKerjasama()
    {
        return $this->belongsTo(StatusKerjasama::class, 'id_status_kerjasama', 'id_status_kerjasama');
    }

    public function jenisDokumen()
    {
        return $this->belongsTo(JenisDokumen::class, 'id_jenis_dokumen', 'id_jenis_dokumen');
    }

    public function usulan()
    {
        return $this->belongsTo(KerjasamaUsulan::class, 'id_kerjasama_usulan', 'id_kerjasama_usulan');
    }

    public function sumberDana()
    {
        return $this->belongsTo(SumberDana::class, 'id_sumber_dana', 'id_sumber_dana');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function bentuk()
    {
        return $this->hasMany(KerjasamaBentuk::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function lampiran()
    {
        return $this->hasMany(KerjasamaLampiran::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function termin()
    {
        return $this->hasMany(KerjasamaTermin::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function anggota()
    {
        return $this->hasMany(KerjasamaAnggota::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function penggiat()
    {
        return $this->hasMany(KerjasamaPenggiat::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function pencairan()
    {
        return $this->hasMany(Pencairan::class, 'id_kerjasama', 'id_kerjasama');
    }
}
