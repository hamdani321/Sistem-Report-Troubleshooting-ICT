<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class UserModel extends Authenticatable
{
    use SoftDeletes, HasRoles;

    protected $table = "users";
    // public $timestamps = false;
    public $fillable = ["id", "role_id", "username", 'status', "email", "password", 'no_hp', 'nip', 'nama_lengkap', 'unit_kerja', 'created_at', 'updated_at', 'deleted_at'];

    public function role(): HasOne
    {
        return $this->hasOne(RoleModel::class, "id", "role_id");
    }
    public function pengaduan(): HasMany
    {
        return $this->hasMany(PengaduanModel::class, "teknisi_id", 'id');
    }
    public function teknisi(): HasOne
    {
        return $this->hasOne(TeknisiModel::class, 'users_id', "id");
    }
}
