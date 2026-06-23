<?php

namespace App\Models;

use App\Models\Concerns\HasUuidPrimaryKey;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuidPrimaryKey, Notifiable;

    protected $table = 'tb_users';

    protected $primaryKey = 'id_users';

    protected $guarded = [];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id_role');
    }

    public function accessLogs()
    {
        return $this->hasMany(UserAccessLog::class, 'id_users', 'id_users');
    }

    public function kerjasama()
    {
        return $this->hasMany(Kerjasama::class, 'id_users', 'id_users');
    }

    public function kerjasamaUsulan()
    {
        return $this->hasMany(KerjasamaUsulan::class, 'id_user', 'id_users');
    }

    public function uploadedKerjasamaLampiran()
    {
        return $this->hasMany(KerjasamaLampiran::class, 'uploaded_by', 'id_users');
    }

    public function target()
    {
        return $this->hasMany(Target::class, 'created_by', 'id_users');
    }
}
