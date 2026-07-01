<?php

namespace App\Repositories\UserRepositories;

use App\Models\PengaduanModel;

class PengaduanRepository
{
    public function deletePengaduan($id)
    {
        return PengaduanModel::where(['id' => $id])->delete();
    }
}
