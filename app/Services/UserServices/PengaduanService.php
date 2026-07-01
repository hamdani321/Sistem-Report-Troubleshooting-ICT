<?php

namespace App\Services\UserServices;

use App\Interfaces\PengaduanServiceInterface;
use App\Models\PengaduanModel;
use App\Repositories\UserRepositories\PengaduanRepository;

class PengaduanService implements PengaduanServiceInterface
{
    private PengaduanRepository $pengaduanRepository;

    public function __construct(PengaduanRepository $pengaduanRepository)
    {
        $this->pengaduanRepository = $pengaduanRepository;
    }

    public function all()
    {
        return PengaduanModel::with(['user', 'teknisi'])->where(['user_id' => session('id')])->orderBy("created_at", "desc")->get();
    }

    public function create($dataPengaduan)
    {
        return PengaduanModel::create($dataPengaduan);
    }

    public function show($id) {}

    public function delete($id)
    {
        return $this->pengaduanRepository->deletePengaduan($id);
    }

    public function update($data) {}
}
