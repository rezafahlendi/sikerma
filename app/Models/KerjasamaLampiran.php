<?php

namespace App\Models;

class KerjasamaLampiran extends SikermaModel
{
    public const STORAGE_DISK = 'public';

    public const STORAGE_DIRECTORY = 'kerjasama-lampiran';

    protected $table = 'tb_kerjasama_lampiran';

    protected $primaryKey = 'id_kerjasama_lampiran';

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id_users');
    }

    public function storedFilePath(): ?string
    {
        if (! is_string($this->file_path) || trim($this->file_path) === '') {
            return null;
        }

        $path = str_replace('\\', '/', trim($this->file_path));
        $path = preg_replace('#^/?storage/#', '', $path);
        $path = preg_replace('#^/?public/#', '', $path);

        return ltrim($path ?? '', '/') ?: null;
    }

    public function downloadFileName(): string
    {
        $storedFileName = basename((string) $this->storedFilePath());

        return $this->file_name ?: ($storedFileName ?: 'lampiran');
    }
}
