<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeknisiModel extends Model
{
    protected $table = "teknisi";
    public $timestamps = true;
    public $fillable = ["id", "users_id", "nama"];
}
