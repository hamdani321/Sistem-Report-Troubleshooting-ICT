<?php

namespace App\Services\AdminServices;

use App\Interfaces\PengaduanServiceInterface;
use App\Models\PengaduanModel;
use App\Repositories\AdminRepositories\PengaduanRepository;

class PengaduanService implements PengaduanServiceInterface
{

    private PengaduanRepository $pengaduanRepository;
    public function __construct(PengaduanRepository $pengaduanRepository)
    {
        $this->pengaduanRepository = $pengaduanRepository;
    }

    public function all($job)
    {
        return PengaduanModel::with(['user'])->where(['kategori' => $job])->orderBy('created_at', "desc")->get();
    }

    public function update($data, $id)
    {
        return $this->pengaduanRepository->update($data, $id);
    }

    public function create($dataPengaduan) {}
    public function show($id) {}
    public function delete($id) {}
}
