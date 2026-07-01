<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class PengaduanModel extends Model
{
    use SoftDeletes;
    protected $table = "pengaduan";
    public $timestamps = true;
    public $fillable = ["id", "user_id", 'ulasan', "nomor_urut", "kode_pengaduan", "foto", "subjek", "kategori", "tanggal_selesai", "keterangan_teknisi", "keterangan", "prioritas", "status", "teknisi_id", "created_at", "updated_at"];

    public function user(): HasOne
    {
        return $this->hasOne(UserModel::class, "id", "user_id")->withTrashed();
    }

    public function teknisi(): HasOne
    {
        return $this->hasOne(UserModel::class, "id", "teknisi_id");
    }

    // public function users(): HasOne
    // {
    //     return $this->hasOne(UserModel::class, 'id', 'teknisi_id');
    // }
}
