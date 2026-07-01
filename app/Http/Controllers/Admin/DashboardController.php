<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaduanModel;
use App\Models\UserModel;
use App\Services\AdminServices\PengaduanService;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    // private $pengaduanService;
    // public function __construct(PengaduanService $pengaduanService)
    // {
    //     $this->pengaduanService = $pengaduanService;
    // }

    public function dashboard_pertahun($tahun)
    {
        $dataStatistik = PengaduanModel::selectRaw("YEAR(created_at) as tahun, MONTH(created_at) as bulan, kategori, COUNT(*) as total")->whereYear('created_at', $tahun)->groupBy("tahun", 'bulan', 'kategori')->orderBy('bulan', 'asc')->get();
        // return response()->json($dataStatistik);

        $dataJumlahBelumSelesai = PengaduanModel::where('status', '!=', 'Done')->count();
        $dataJumlahSelesai = PengaduanModel::where('status', 'Done')->count();

        $dataSelesaiBerdasarkanKategori = PengaduanModel::get()->groupBy(['kategori', 'status']);
        // return response()->json($dataSelesaiBerdasarkanKategori);

        $dataPengaduan = PengaduanModel::with(['teknisi:id,username'])->orderBy('created_at', "desc")->get(['kategori', 'teknisi_id', 'status']); //PengaduanModel::with(['user', 'teknisi'])->orderBy('created_at', "desc")->get(); //collect($this->pengaduanService->all());

        $jumlahPengaduanSoftware = $dataPengaduan->where('kategori', 'Software')->count();

        $jumlahPengaduanJaringan = $dataPengaduan->where('kategori', 'Jaringan')->count();

        $jumlahSoftwareBelumSelesai = $dataPengaduan->where('kategori', 'Software')->where('status', "!=", 'Done')->count();

        $jumlahJaringanBelumSelesai = $dataPengaduan->where('kategori', 'Jaringan')->where('status', "!=", 'Done')->count();

        $jumlahSoftwareSelesai = $dataPengaduan->where('kategori', 'Software')->where('status', 'Done')->count();

        $jumlahJaringanSelesai = $dataPengaduan->where('kategori', 'Jaringan')->where('status', 'Done')->count();

        $pengaduanPerTeknisi = UserModel::with(['pengaduan' => function ($queryPengaduan) {
            return $queryPengaduan->select(['teknisi_id', 'kategori', 'status', 'prioritas']);
        }])->where('role_id', 3)->get(['id', 'role_id', 'username']);
        // return response()->json($pengaduanPerTeknisi);

        return view("admin-views.dashboard2", compact(
            'pengaduanPerTeknisi',
            'dataSelesaiBerdasarkanKategori',
            'jumlahPengaduanSoftware',
            'jumlahPengaduanJaringan',
            'jumlahSoftwareBelumSelesai',
            'jumlahJaringanBelumSelesai',
            'jumlahSoftwareSelesai',
            'jumlahJaringanSelesai',
            'dataStatistik',
            'dataJumlahBelumSelesai',
            'dataJumlahSelesai'
        ));
    }

    public function index(Request $request)
    {
        $dataSelesaiBerdasarkanKategori = PengaduanModel::get()->groupBy(['kategori', 'status']);

        $dataStatistik = PengaduanModel::selectRaw("YEAR(created_at) as tahun, MONTH(created_at) as bulan, kategori, COUNT(*) as total")->groupBy("tahun", 'bulan', 'kategori')->get();
        // $dataJumlahBelumSelesai = PengaduanModel::where('status', '!=', 'Done')->count();
        // $dataJumlahSelesai = PengaduanModel::where('status', 'Done')->count();
        // return response()->json($dataStatistik);
        $dataPengaduan = PengaduanModel::with(['teknisi:id,username'])->orderBy('created_at', "desc")->get(['kategori', 'teknisi_id', 'status']); //collect($this->pengaduanService->all());

        $dataJumlahBelumSelesai = $dataPengaduan->where('status', "!=", "Done")->count();
        $dataJumlahSelesai = $dataPengaduan->where('status', 'Done')->count();

        $jumlahPengaduanSoftware = $dataPengaduan->where('kategori', 'Software')->count();

        $jumlahPengaduanJaringan = $dataPengaduan->where('kategori', 'Jaringan')->count();

        $jumlahSoftwareBelumSelesai = $dataPengaduan->where('kategori', 'Software')->where('status', "!=", 'Done')->count();

        $jumlahJaringanBelumSelesai = $dataPengaduan->where('kategori', 'Jaringan')->where('status', "!=", 'Done')->count();

        $jumlahSoftwareSelesai = $dataPengaduan->where('kategori', 'Software')->where('status', 'Done')->count();

        $jumlahJaringanSelesai = $dataPengaduan->where('kategori', 'Jaringan')->where('status', 'Done')->count();


        $pengaduanPerTeknisi = UserModel::with(['pengaduan' => function ($queryPengaduan) {
            return $queryPengaduan->select(['teknisi_id', 'kategori', 'status', 'prioritas']);
        }])->where('role_id', 3)->get(['id', 'role_id', 'username']);
        // return response()->json($pengaduanPerTeknisi);

        return view("admin-views.dashboard2", compact(
            "pengaduanPerTeknisi",
            'jumlahPengaduanSoftware',
            'jumlahPengaduanJaringan',
            'jumlahSoftwareBelumSelesai',
            'jumlahJaringanBelumSelesai',
            'jumlahSoftwareSelesai',
            'jumlahJaringanSelesai',
            'dataStatistik',
            'dataJumlahBelumSelesai',
            'dataSelesaiBerdasarkanKategori',
            'dataJumlahSelesai'
        ));
        // $jumlahPengaduan = $dataPengaduan->count();
        // $jumlahPengaduanHigh = $dataPengaduan->where("prioritas", "High")->count();
        // $jumlahPengaduanMedium = $dataPengaduan->where("prioritas", "Medium")->count();
        // $jumlahPengaduanLow = $dataPengaduan->where("prioritas", "Low")->count();
        // $jumlahPengaduanDone = $dataPengaduan->where("status", "Done")->count();
        // $jumlahPengaduanBelumSelesai = $dataPengaduan->where("status", "Request")->count();
        // $jumlahPengaduanSoftware = $dataPengaduan->where("kategori", "Software")->count();
        // $jumlahPengaduanJaringan = $dataPengaduan->where("kategori", "Jaringan")->count();

        // $jumlahPengaduanSoftwareBelumSelesai = PengaduanModel::where(['kategori' => "Software"])->get()->count(); // $dataPengaduan->where(["kategori" => "Software"])->where("status", '=', 'Done')->count();
        // // return response()->json($jumlahPengaduanSoftwareBelumSelesai);
        // $jumlahPengaduanJaringanBelumSelesai =   $dataPengaduan->where(["kategori" => "Jaringan"])->where("status", '=', 'Done')->count();


    }
}
