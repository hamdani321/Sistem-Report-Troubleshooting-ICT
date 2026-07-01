<?php

namespace App\Interfaces;

interface PengaduanServiceInterface
{
    public function create($dataPengaduan);
    public function show($id);
    public function delete($id);
}
