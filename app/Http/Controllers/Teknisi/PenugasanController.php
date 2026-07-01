<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\PengaduanModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenugasanController extends Controller
{
    public function penugasan()
    {
        $dataPengaduan = PengaduanModel::with(['teknisi', "user"])->where(['teknisi_id' => Auth::id()])->get();
        return view('teknisi-views.penugasan', compact('dataPengaduan'));
    }

    public function edit_keterangan(Request $request)
    {
        $pengaduan  = PengaduanModel::find($request->input("pengaduan_id"));
        $pengaduan->status = "Done";
        $pengaduan->teknisi_id = session('id');
        $pengaduan->keterangan_teknisi = $request->input('keterangan_teknisi');
        $pengaduan->tanggal_selesai = now("Asia/Jakarta");
        if ($pengaduan->save()) {
            return back()->with('message', "Berhasil edit pengaduan");
        }
        return back()->with('message', "Gagal edit pengaaduan!");
    }

    public function detail_pengaduan($pengaduanId)
    {
        $pengaduan = PengaduanModel::with(['teknisi'])->where(['id' => $pengaduanId])->first();
        return view('teknisi-views.detail-pengaduan', compact("pengaduan"));
    }

    public function set_prioritas($pengaduanId, $prioritas)
    {

        $pengaduan = PengaduanModel::find($pengaduanId);

        if ($pengaduan) {
            $pengaduan->prioritas = $prioritas;

            $pengaduan->save();
            return redirect("/teknisi/penugasan");
        }
    }
}
