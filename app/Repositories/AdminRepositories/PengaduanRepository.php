<?php

namespace App\Repositories\AdminRepositories;

use App\Models\PengaduanModel;

class PengaduanRepository
{
    public function update($data, $id)
    {
        return PengaduanModel::where(['id' => $id])->update($data);
    }
}
